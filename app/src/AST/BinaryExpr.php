<?php

namespace Compilador\AST;

use Compilador\Lexer\TokenType;

final class BinaryExpr extends Expression
{
    public function __construct(
        public IExpr $left,
        public TokenType $operator,
        public IExpr $right
    ) {}
}
