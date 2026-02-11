<?php

namespace Compilador\AST;

final class GroupingExpr extends Expression
{
    public function __construct(public IExpr $expression) {}
}
