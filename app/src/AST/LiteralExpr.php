<?php
namespace Compilador\AST;

final class LiteralExpr extends Expression
{
    public function __construct(public mixed $value) {}
}
