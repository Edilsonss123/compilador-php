<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\IStmt;
use Compilador\AST\InitialStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\ParseException;
use Compilador\Parser\StatementParser;

final class InitialStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::INITIAL) {
            return null;
        }

        $tokens->expect(TokenType::INITIAL);
        if ($tokens->current()?->type === TokenType::LBRACE) {
            throw ParseException::unexpectedToken(
                $tokens->current(),
                'INITIAL não aceita bloco; use apenas "initial"'
            );
        }

        return new InitialStmt();
    }
}
