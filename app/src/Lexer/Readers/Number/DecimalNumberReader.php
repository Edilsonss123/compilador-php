<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\Number\AbstractNumberReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class DecimalNumberReader extends AbstractNumberReader
{
    public function canRead(IStream $stream): bool
    {
        return ctype_digit($stream->current())
            || ($stream->current() === '.' && ctype_digit($stream->peek()));
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();
        $value = '';
        $hasDot = false;

        while (($char = $stream->current()) !== null) {
            if (ctype_digit($char)) {
                $value .= $char;
                $stream->advance();
                continue;
            }

            if ($char === '.' && !$hasDot) {
                $hasDot = true;
                $value .= '.';
                $stream->advance();
                continue;
            }

            break;
        }

        // exponencial
        if (in_array($stream->current(), ['e', 'E'], true)) {
            $value .= $this->readExponent($stream);
        }

        return new Token(TokenType::NUMBER, $value, $line, $column);
    }

    private function readExponent(IStream $stream): string
    {
        $value = $stream->current();
        $stream->advance();

        if (in_array($stream->current(), ['+', '-'], true)) {
            $value .= $stream->current();
            $stream->advance();
        }

        if (!ctype_digit($stream->current())) {
            throw new LexerException('Expoente inválido', $stream->getLine(), $stream->getColumn());
        }

        while (ctype_digit($stream->current())) {
            $value .= $stream->current();
            $stream->advance();
        }

        return $value;
    }
}
