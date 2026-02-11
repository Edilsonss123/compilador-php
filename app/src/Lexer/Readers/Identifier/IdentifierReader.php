<?php
namespace Compilador\Lexer\Readers\Identifier;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class IdentifierReader implements IReader
{
    public function canRead(IStream $stream): bool
    {
        $char = $stream->current();
        return $char !== null && (ctype_alpha($char) || $char === '_');
    }

    public function read(IStream $stream): Token
    {
        $startLine = $stream->getLine();
        $startColumn = $stream->getColumn();
        $value = '';

        $char = $stream->current();
        if ($char === null || (!ctype_alpha($char) && $char !== '_')) {
            throw new LexerInternalException(
                "IdentifierReader chamado com caractere inválido '{$char}'",
                $startLine,
                $startColumn
            );
        }

        while (($char = $stream->current()) !== null) {
            if (!ctype_alnum($char) && $char !== '_') {
                break;
            }

            $value .= $char;
            $stream->advance();
        }

        return new Token(TokenType::IDENTIFIER, $value, $startLine, $startColumn);
    }
}
