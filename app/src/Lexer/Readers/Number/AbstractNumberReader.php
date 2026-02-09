<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Readers\IReader;

abstract class AbstractNumberReader implements IReader
{
    protected function isDigit(?string $char): bool
    {
        return $char !== null && ctype_digit($char);
    }
}
