<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\IStmt;
use Compilador\AST\ReturnStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class ReturnStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::RETURN) {
            return null;
        }

        $tokens->expect(TokenType::RETURN);
        $value = null;

        if ($tokens->current()?->type !== TokenType::SEMICOLON) {
            $value = $parser->expressions()->parse();
        }

        $tokens->expect(TokenType::SEMICOLON);
        return new ReturnStmt($value);
    }
}
