<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;

;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class HexNumberReader extends AbstractNumberReader
{
    public function canRead(IStream $stream): bool
    {
        return $stream->current() === '0'
            && in_array(strtolower($stream->peek() ?? ''), ['x'], true);
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();
        $value = '';

        $value .= $stream->current(); // 0
        $stream->advance();

        $value .= $stream->current(); // x
        $stream->advance();

        if (!ctype_xdigit($stream->current())) {
            throw new LexerException('Hexadecimal inválido', $stream->getLine(), $stream->getColumn());
        }

        while (ctype_xdigit($stream->current())) {
            $value .= $stream->current();
            $stream->advance();
        }

        return new Token(TokenType::NUMBER, $value, $line, $column);
    }
}
