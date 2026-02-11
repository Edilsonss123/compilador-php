<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\EchoStmt;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class EchoStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        $token = $tokens->current();

        if ($token === null || $token->type !== TokenType::ECHO) {
            return null;
        }

        $tokens->next(); // consume `echo`
        $argument = $parser->expressions()->parse();
        $tokens->expect(TokenType::SEMICOLON);

        return new EchoStmt($argument);
    }
}
