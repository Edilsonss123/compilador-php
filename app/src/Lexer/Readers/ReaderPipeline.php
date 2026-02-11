<?php
namespace Compilador\Lexer\Readers;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\Skip\SkipReaderChain;
use Compilador\Lexer\Token;

final class ReaderPipeline
{
    private ReaderChain $readerChain;
    private SkipReaderChain $skipReaderChain;

    public function __construct(
        ?ReaderChain $readerChain = null,
        ?SkipReaderChain $skipReaderChain = null
    ) {
        $this->readerChain = $readerChain ?? new ReaderChain;
        $this->skipReaderChain = $skipReaderChain ?? new SkipReaderChain;
    }

    public function skipAll(IStream $stream): void
    {
        $this->skipReaderChain->skipAll($stream);
    }

    public function read(IStream $stream): Token
    {
        return $this->readerChain->read($stream);
    }
}
