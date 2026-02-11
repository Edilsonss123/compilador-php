<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\ForStmt;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class ForStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::FOR) {
            return null;
        }

        $tokens->expect(TokenType::FOR);
        $tokens->expect(TokenType::LPAREN);

        $init = null;
        if ($tokens->current()?->type !== TokenType::SEMICOLON) {
            $init = $parser->expressions()->parse();
        }
        $tokens->expect(TokenType::SEMICOLON);

        $condition = null;
        if ($tokens->current()?->type !== TokenType::SEMICOLON) {
            $condition = $parser->expressions()->parse();
        }
        $tokens->expect(TokenType::SEMICOLON);

        $increment = null;
        if ($tokens->current()?->type !== TokenType::RPAREN) {
            $increment = $parser->expressions()->parse();
        }
        $tokens->expect(TokenType::RPAREN);

        $body = $parser->parseStatement();
        return new ForStmt($init, $condition, $increment, $body);
    }
}
