<?php

namespace Compilador\Parser\StatementRules;

use Compilador\AST\ClassDecl;
use Compilador\AST\IStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\IStatementRule;
use Compilador\Parser\StatementParser;

final class ClassDeclStatementRule implements IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt
    {
        $tokens = $parser->tokens();
        if ($tokens->current()?->type !== TokenType::T_CLASS) {
            return null;
        }

        $tokens->expect(TokenType::T_CLASS);
        $name = (string) $tokens->expect(TokenType::IDENTIFIER)->value;
        $body = $parser->parseBlock();

        return new ClassDecl($name, $body);
    }
}
