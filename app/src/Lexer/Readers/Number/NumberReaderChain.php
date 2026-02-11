<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\AbstractReaderChain;
use Compilador\Lexer\Readers\Number\BinaryNumberReader;
use Compilador\Lexer\Readers\Number\DecimalNumberReader;
use Compilador\Lexer\Readers\Number\HexNumberReader;
use Compilador\Lexer\Readers\Number\OctalNumberReader;

final class NumberReaderChain extends AbstractReaderChain
{
    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Readers conseguiu processar a entrada';

    protected function buildReaders(): array
    {
        return [
            new HexNumberReader,
            new BinaryNumberReader,
            new OctalNumberReader,
            new DecimalNumberReader
        ];
    }

    public function valid(IStream $stream): bool
    {
        return ctype_digit($stream->current());
    }
}
