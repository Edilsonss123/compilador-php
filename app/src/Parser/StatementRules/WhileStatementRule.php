<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\IStmt;
use Compilador\AST\WhileStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class WhileStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::WHILE) {
            return null;
        }

        $tokens->expect(TokenType::WHILE);
        $tokens->expect(TokenType::LPAREN);
        $condition = $parser->expressions()->parse();
        $tokens->expect(TokenType::RPAREN);

        $body = $parser->parseStatement();
        return new WhileStmt($condition, $body);
    }
}
