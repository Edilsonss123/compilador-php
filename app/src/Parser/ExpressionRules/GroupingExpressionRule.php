<?php

namespace Compilador\Parser\ExpressionRules;

use Compilador\AST\GroupingExpr;
use Compilador\AST\IExpr;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\ExpressionParser;
use Compilador\Parser\IExpressionRule;

final class GroupingExpressionRule implements IExpressionRule
{
    public function __construct(
        private ExpressionParser $parser
    ) {}

    public function parse(BufferedTokenStream $tokens): ?IExpr
    {
        $token = $tokens->current();
        if ($token === null || $token->type !== TokenType::LPAREN) {
            return null;
        }

        $tokens->expect(TokenType::LPAREN);
        $expression = $this->parser->parse();
        $tokens->expect(TokenType::RPAREN);

        return new GroupingExpr($expression);
    }
}
