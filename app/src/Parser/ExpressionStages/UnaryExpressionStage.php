<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\IExpr;
use Compilador\AST\UnaryExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;

final class UnaryExpressionStage implements IExpressionStage
{
    public function __construct(
        private BufferedTokenStream $tokens,
        private IExpressionStage $call
    ) {}

    public function parse(): IExpr
    {
        $token = $this->tokens->current();
        if ($token !== null && ($token->type === TokenType::NOT || $token->type === TokenType::MINUS)) {
            $operator = $token->type;
            $this->tokens->next();
            $right = $this->parse();
            return new UnaryExpr($operator, $right);
        }

        return $this->call->parse();
    }
}
