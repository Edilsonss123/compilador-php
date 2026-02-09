<?php
namespace Compilador\Lexer\Readers\String;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

abstract class AbstractStringReader implements IReader
{
    private const NEW_LINE = "\n";

    public function __construct(
        private readonly string $delimiter
    ) {}

    public function canRead(IStream $stream): bool
    {
        return $stream->current() === $this->delimiter;
    }

    public function read(IStream $stream): Token
    {
        $startLine = $stream->getLine();
        $startColumn = $stream->getColumn();
        $value = '';

        $stream->advance(); // aspas inicial

        while (true) {
            if ($stream->isAtEnd()) {
                throw new LexerException('String não fechada', $startLine, $startColumn);
            }

            $char = $stream->current();

            if ($char === $this->delimiter) {
                $stream->advance();
                break;
            }

            if ($char === self::NEW_LINE) {
                throw new LexerException(
                    'String não pode conter quebra de linha',
                    $stream->getLine(),
                    $stream->getColumn()
                );
            }

            if ($char === '\\') {
                $stream->advance();
                $escaped = $stream->current();

                $value .= match ($escaped) {
                    '"', "'", '\\' => $escaped,
                    'n' => "\n",
                    't' => "\t",
                    default => throw new LexerException(
                        "Escape inválido \\{$escaped}",
                        $stream->getLine(),
                        $stream->getColumn()
                    ),
                };

                $stream->advance();
                continue;
            }

            $value .= $char;
            $stream->advance();
        }

        return new Token(TokenType::STRING, $value, $startLine, $startColumn);
    }
}
