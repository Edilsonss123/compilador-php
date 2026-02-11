<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\BinaryExpr;
use Compilador\AST\IExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;

abstract class AbstractBinaryExpressionStage implements IExpressionStage
{
    public function __construct(
        protected BufferedTokenStream $tokens,
        protected IExpressionStage $next
    ) {}

    public function parse(): IExpr
    {
        $expr = $this->next->parse();

        while (true) {
            $token = $this->tokens->current();
            if ($token === null || !in_array($token->type, $this->operators(), true)) {
                break;
            }

            $operator = $token->type;
            $this->tokens->next();
            $right = $this->next->parse();
            $expr = new BinaryExpr($expr, $operator, $right);
        }

        return $expr;
    }

    /**
     * @return TokenType[]
     */
    abstract protected function operators(): array;
}
