<?php
namespace Compilador\Lexer\Readers\Identifier;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class IdentifierReader implements IReader
{
    private const KEYWORDS = [
        'if'     => TokenType::IF,
        'else'   => TokenType::ELSE,
        'while'  => TokenType::WHILE,
        'for'    => TokenType::FOR,
        'return' => TokenType::RETURN,
        'true'   => TokenType::TRUE,
        'false'  => TokenType::FALSE,
        'null'   => TokenType::NULL,
        'initial'=> TokenType::INITIAL,
        'finish' => TokenType::FINISH,
        'and' => TokenType::AND,
        'or'  => TokenType::OR,
    ];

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

        while (true) {
            $char = $stream->current();
            if ($char === null || (!ctype_alnum($char) && $char !== '_')) {
                break;
            }

            $value .= $char;
            $stream->advance();
        }

        $normalized = strtolower($value);
        $type = self::KEYWORDS[$normalized] ?? TokenType::IDENTIFIER;
        return new Token($type, $value, $startLine, $startColumn);
    }
}
