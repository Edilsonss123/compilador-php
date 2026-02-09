<?php
namespace Compilador\Lexer\Readers;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Token;

interface IReader
{
    public function canRead(IStream $stream): bool;

    public function read(IStream $stream): Token;
}
