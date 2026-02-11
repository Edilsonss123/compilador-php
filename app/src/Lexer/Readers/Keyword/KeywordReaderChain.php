<?php
namespace Compilador\Lexer\Readers\Keyword;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\AbstractReaderChain;

final class KeywordReaderChain extends AbstractReaderChain
{
    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader de keyword conseguiu processar a entrada';

    protected function buildReaders(): array
    {
        return [
            new KeywordReader,
        ];
    }

    public function valid(IStream $stream): bool
    {
        foreach ($this->readers as $reader) {
            if ($reader->canRead($stream)) {
                return true;
            }
        }

        return false;
    }
}
