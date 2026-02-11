<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\FunctionDecl;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class FunctionDeclStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::T_FUNCTION) {
            return null;
        }

        $tokens->expect(TokenType::T_FUNCTION);
        $name = (string) $tokens->expect(TokenType::IDENTIFIER)->value;

        $tokens->expect(TokenType::LPAREN);
        $params = [];

        if ($tokens->current()?->type !== TokenType::RPAREN) {
            $params[] = (string) $tokens->expect(TokenType::IDENTIFIER)->value;
            while ($tokens->current()?->type === TokenType::COMMA) {
                $tokens->next();
                $params[] = (string) $tokens->expect(TokenType::IDENTIFIER)->value;
            }
        }

        $tokens->expect(TokenType::RPAREN);
        $body = $parser->parseBlock();

        return new FunctionDecl($name, $params, $body);
    }
}
