<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\Number\AbstractNumberReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class OctalNumberReader extends AbstractNumberReader
{
    public function canRead(IStream $stream): bool
    {
        return $stream->current() === '0'
            && strtolower($stream->peek() ?? '') === 'o';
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

        if (!$this->isDigit($stream->current()) || $stream->current() > '7') {
            throw new LexerException('Octal inválido', $stream->getLine(), $stream->getColumn());
        }

        while ($this->isDigit($stream->current()) && $stream->current() <= '7') {
            $value .= $stream->current();
            $stream->advance();
        }

        return new Token(TokenType::NUMBER, $value, $line, $column);
    }
}
