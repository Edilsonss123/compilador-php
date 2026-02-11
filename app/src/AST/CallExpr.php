<?php

namespace Compilador\AST;

final class CallExpr extends Expression
{
    /**
     * @param IExpr[] $arguments
     */
    public function __construct(
        public IExpr $callee,
        public array $arguments
    ) {}
}
