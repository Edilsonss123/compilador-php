<?php
namespace Compilador\Lexer\Input;

use Compilador\Lexer\LexerInternalException;

final class SourceCharStream implements IStream
{
    private const NEW_LINE = "\n";

    private int $position = 0;
    private int $line = 1;
    private int $column = 1;
    private int $length;

    public function __construct(
        private readonly string $source
    ) {
        $this->length = strlen($source);
    }

    public function current(): ?string
    {
        return $this->isAtEnd()
            ? null
            : $this->source[$this->position];
    }

    public function peek(int $offset = 1): ?string
    {
        $pos = $this->position + $offset;

        return $pos < $this->length
            ? $this->source[$pos]
            : null;
    }

    public function advance(): void
    {
        if ($this->isAtEnd()) {
            throw new LexerInternalException(
                'advance() chamado após EOF',
                $this->line,
                $this->column
            );
        }

        $char = $this->current();

        if ($char === self::NEW_LINE) {
            $this->line++;
            $this->column = 1;
        } else {
            $this->column++;
        }

        $this->position++;
    }

    public function isAtEnd(): bool
    {
        return $this->position >= $this->length;
    }

    public function getLine(): int
    {
        return $this->line;
    }

    public function getColumn(): int
    {
        return $this->column;
    }
}
