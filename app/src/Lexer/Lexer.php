<?php
namespace Compilador\Lexer;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\Skip\SkipReaderChain;
use Compilador\Lexer\Readers\ReaderChain;

final class Lexer
{
    public function __construct(
        private readonly IStream $stream,
        private readonly ReaderChain $readerChain,
        private readonly SkipReaderChain $skipReaderChain
    ) {}

    public function tokenize(): \Generator
    {
        while (!$this->stream->isAtEnd()) {
            $this->skipReaderChain->skipAll($this->stream);

            if ($this->stream->isAtEnd()) {
                break;
            }

            yield $this->readerChain->read($this->stream);
        }

        yield new Token(TokenType::EOF);
    }
}
