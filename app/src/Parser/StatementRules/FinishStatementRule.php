<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\FinishStmt;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\ParseException;
use Compilador\Parser\StatementParser;

final class FinishStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::FINISH) {
            return null;
        }

        $tokens->expect(TokenType::FINISH);
        if ($tokens->current()?->type === TokenType::LBRACE) {
            throw ParseException::unexpectedToken(
                $tokens->current(),
                'FINISH não aceita bloco; use apenas "finish"'
            );
        }

        return new FinishStmt();
    }
}
