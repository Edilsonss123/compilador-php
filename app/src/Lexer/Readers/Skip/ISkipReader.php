<?php
namespace Compilador\Lexer\Readers\Skip;

use Compilador\Lexer\Input\IStream;

interface ISkipReader
{
    public function canSkip(IStream $stream): bool;

    public function skip(IStream $stream): void;
}
