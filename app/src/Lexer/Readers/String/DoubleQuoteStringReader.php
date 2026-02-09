<?php
namespace Compilador\Lexer\Readers\String;

final class DoubleQuoteStringReader extends AbstractStringReader
{
    public function __construct()
    {
        parent::__construct('"');
    }
}
