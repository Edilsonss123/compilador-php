<?php
namespace Compilador\Lexer\Readers\Identifier;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\AbstractReaderChain;

final class IdentifierReaderChain extends AbstractReaderChain
{
    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader de identificador conseguiu processar a entrada';

    protected function buildReaders(): array
    {
        return [
            new IdentifierReader,
        ];
    }

    public function valid(IStream $stream): bool
    {
        $char = $stream->current();
        return $char !== null && (ctype_alpha($char) || $char === '_');
    }
}
