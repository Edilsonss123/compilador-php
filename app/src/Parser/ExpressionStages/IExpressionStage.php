<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\IExpr;

interface IExpressionStage
{
    public function parse(): IExpr;
}
