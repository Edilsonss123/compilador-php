<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\IfStmt;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class IfStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::IF) {
            return null;
        }

        $tokens->expect(TokenType::IF);
        $tokens->expect(TokenType::LPAREN);
        $condition = $parser->expressions()->parse();
        $tokens->expect(TokenType::RPAREN);

        $thenBranch = $parser->parseStatement();
        $elseBranch = null;

        if ($tokens->current()?->type === TokenType::ELSE) {
            $tokens->next();
            $elseBranch = $parser->parseStatement();
        }

        return new IfStmt($condition, $thenBranch, $elseBranch);
    }
}
