<?php

namespace Compilador\Parser\ExpressionRules;

use Compilador\AST\IExpr;
use Compilador\AST\LiteralExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\IExpressionRule;

final class NumberExpressionRule implements IExpressionRule
{
    public function parse(BufferedTokenStream $tokens): ?IExpr
    {
        $token = $tokens->current();
        if ($token === null || $token->type !== TokenType::NUMBER) {
            return null;
        }

        $tokens->next();
        return new LiteralExpr($this->normalizeNumber($token->value));
    }

    private function normalizeNumber(mixed $value): int|float|string
    {
        if (!is_string($value)) {
            return $value;
        }

        if (str_contains($value, '.') || str_contains($value, 'e') || str_contains($value, 'E')) {
            return (float) $value;
        }

        return (int) $value;
    }
}
