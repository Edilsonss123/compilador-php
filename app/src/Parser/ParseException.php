<?php

namespace Compilador\Parser;

use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;
use Exception;

final class ParseException extends Exception
{
    public static function expectedToken(TokenType $expected, ?Token $found, string $context = ''): self
    {
        $expectedLabel = $expected->value;
        $foundLabel = $found?->type->value ?? 'EOF';
        $message = sprintf('esperado %s, encontrado %s', $expectedLabel, $foundLabel);

        return new self(self::format($message, $found, $context));
    }

    public static function unexpectedToken(Token $token, string $context = ''): self
    {
        $message = sprintf('token inesperado %s', $token->type->value);
        return new self(self::format($message, $token, $context));
    }

    public static function unexpectedEof(string $context = ''): self
    {
        return new self(self::format('fim de arquivo inesperado', null, $context));
    }

    private static function format(string $message, ?Token $token, string $context): string
    {
        $line = $token?->line;
        $column = $token?->column;
        $location = $line !== null && $column !== null
            ? sprintf('%d:%d', $line, $column)
            : 'EOF';

        $suffix = $context !== '' ? ' (' . $context . ')' : '';
        return sprintf('Erro sintático em %s - %s%s', $location, $message, $suffix);
    }
}
