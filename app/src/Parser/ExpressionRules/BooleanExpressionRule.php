<?php

namespace Compilador\Parser\ExpressionRules;

use Compilador\AST\IExpr;
use Compilador\AST\LiteralExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\IExpressionRule;

final class BooleanExpressionRule implements IExpressionRule
{
    public function parse(BufferedTokenStream $tokens): ?IExpr
    {
        $token = $tokens->current();
        if ($token === null) {
            return null;
        }

        if ($token->type !== TokenType::TRUE && $token->type !== TokenType::FALSE) {
            return null;
        }

        $tokens->next();
        return new LiteralExpr($token->type === TokenType::TRUE);
    }
}
