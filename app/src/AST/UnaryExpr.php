<?php

namespace Compilador\AST;

use Compilador\Lexer\TokenType;

final class UnaryExpr extends Expression
{
    public function __construct(
        public TokenType $operator,
        public IExpr $right
    ) {}
}
