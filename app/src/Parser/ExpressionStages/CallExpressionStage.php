<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\CallExpr;
use Compilador\AST\IExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;

final class CallExpressionStage implements IExpressionStage
{
    /**
     * @param callable(): IExpr $parseExpression
     */
    public function __construct(
        private BufferedTokenStream $tokens,
        private IExpressionStage $primary,
        private $parseExpression
    ) {}

    public function parse(): IExpr
    {
        $expr = $this->primary->parse();

        while (true) {
            $token = $this->tokens->current();
            if ($token === null || $token->type !== TokenType::LPAREN) {
                break;
            }

            $this->tokens->next();
            $arguments = [];

            if ($this->tokens->current()?->type !== TokenType::RPAREN) {
                $arguments[] = ($this->parseExpression)();
                while ($this->tokens->current()?->type === TokenType::COMMA) {
                    $this->tokens->next();
                    $arguments[] = ($this->parseExpression)();
                }
            }

            $this->tokens->expect(TokenType::RPAREN);
            $expr = new CallExpr($expr, $arguments);
        }

        return $expr;
    }
}
