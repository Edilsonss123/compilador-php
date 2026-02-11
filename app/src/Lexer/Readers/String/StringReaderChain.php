<?php
namespace Compilador\Lexer\Readers\String;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\AbstractReaderChain;

final class StringReaderChain extends AbstractReaderChain
{
    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader de string conseguiu processar a entrada';

    protected function buildReaders(): array
    {
        return [
            new DoubleQuoteStringReader,
            new SingleQuoteStringReader,
        ];
    }

    public function valid(IStream $stream): bool
    {
        $char = $stream->current();
        return $char === '"' || $char === "'";
    }
}
