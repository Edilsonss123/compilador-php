<?php

namespace Compilador\Parser;

use Compilador\AST\BlockStmt;
use Compilador\Lexer\TokenType;

final class BlockParser
{
    public function __construct(
        private BufferedTokenStream $tokens,
        private StatementParser $statementParser
    ) {}

    public function parse(): BlockStmt
    {
        $this->tokens->expect(TokenType::LBRACE);
        $statements = [];

        while (true) {
            $token = $this->tokens->current();
            if ($token === null) {
                throw ParseException::unexpectedEof('fechamento de bloco ausente: esperado RBRACE');
            }

            if ($token->type === TokenType::RBRACE) {
                break;
            }

            $statements[] = $this->statementParser->parseStatement();
        }

        $this->tokens->expect(TokenType::RBRACE);

        return new BlockStmt($statements);
    }
}
