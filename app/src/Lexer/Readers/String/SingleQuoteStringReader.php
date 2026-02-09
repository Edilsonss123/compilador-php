<?php
namespace Compilador\Lexer\Readers\String;

final class SingleQuoteStringReader extends AbstractStringReader
{
    public function __construct()
    {
        parent::__construct("'");
    }
}
