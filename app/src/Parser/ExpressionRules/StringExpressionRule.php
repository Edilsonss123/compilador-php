<?php

namespace Compilador\Parser\ExpressionRules;

use Compilador\AST\IExpr;
use Compilador\AST\LiteralExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\IExpressionRule;

final class StringExpressionRule implements IExpressionRule
{
    public function parse(BufferedTokenStream $tokens): ?IExpr
    {
        $token = $tokens->current();
        if ($token === null || $token->type !== TokenType::STRING) {
            return null;
        }

        $tokens->next();
        return new LiteralExpr($token->value);
    }
}
