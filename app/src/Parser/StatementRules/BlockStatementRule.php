<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class BlockStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::LBRACE) {
            return null;
        }

        return $parser->blocks()->parse();
    }
}
