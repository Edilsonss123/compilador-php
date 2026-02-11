<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\ExpressionStmt;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\ParseException;
use Compilador\Parser\StatementParser;

final class ExpressionStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current() === null) {
            return null;
        }

        $expr = $parser->expressions()->parse();
        $semicolon = $tokens->match(TokenType::SEMICOLON);

        if ($semicolon === null) {
            throw ParseException::expectedToken(
                TokenType::SEMICOLON,
                $tokens->current(),
                'fim de statement de expressão'
            );
        }

        return new ExpressionStmt($expr);
    }
}
