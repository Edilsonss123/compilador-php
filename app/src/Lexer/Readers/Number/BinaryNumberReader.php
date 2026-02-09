<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\Number\AbstractNumberReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class BinaryNumberReader extends AbstractNumberReader
{
    public function canRead(IStream $stream): bool
    {
        return $stream->current() === '0'
            && strtolower($stream->peek() ?? '') === 'b';
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();
        $value = '';

        $value .= $stream->current();
        $stream->advance();

        $value .= $stream->current();
        $stream->advance();

        if (!in_array($stream->current(), ['0', '1'], true)) {
            throw new LexerException('Binário inválido', $stream->getLine(), $stream->getColumn());
        }

        while (in_array($stream->current(), ['0', '1'], true)) {
            $value .= $stream->current();
            $stream->advance();
        }

        return new Token(TokenType::NUMBER, $value, $line, $column);
    }
}
