<?php

namespace Compilador\Parser;

use Compilador\AST\IExpr;

interface IExpressionRule
{
    public function parse(BufferedTokenStream $tokens): ?IExpr;
}
