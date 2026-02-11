<?php

namespace Compilador\Parser\ExpressionRules;

use Compilador\AST\IExpr;
use Compilador\AST\Expression\IdentifierExpression;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\IExpressionRule;

final class IdentifierExpressionRule implements IExpressionRule
{
    public function parse(BufferedTokenStream $tokens): ?IExpr
    {
        $token = $tokens->current();
        if ($token === null || $token->type !== TokenType::IDENTIFIER) {
            return null;
        }

        $tokens->next();
        return new IdentifierExpression((string) $token->value);
    }
}
