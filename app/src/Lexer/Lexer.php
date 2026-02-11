<?php
namespace Compilador\Lexer;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\ReaderPipeline;
use Compilador\Lexer\Readers\ReaderChain;
use Compilador\Lexer\Readers\Skip\SkipReaderChain;

final class Lexer
{
    private readonly IStream $stream;
    private readonly ReaderPipeline $pipeline;

    public function __construct(
        IStream $stream,
        ReaderPipeline|ReaderChain $pipeline,
        ?SkipReaderChain $skipReaderChain = null
    ) {
        $this->stream = $stream;

        if ($pipeline instanceof ReaderPipeline) {
            $this->pipeline = $pipeline;
            return;
        }

        $this->pipeline = new ReaderPipeline(
            $pipeline,
            $skipReaderChain ?? new SkipReaderChain()
        );
    }

    public function tokenize(): \Generator
    {
        while (!$this->stream->isAtEnd()) {
            $this->pipeline->skipAll($this->stream);

            if ($this->stream->isAtEnd()) {
                break;
            }

            yield $this->pipeline->read($this->stream);
        }

        yield new Token(TokenType::EOF);
    }
}
