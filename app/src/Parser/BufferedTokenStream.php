<?php

namespace Compilador\Parser;

use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class BufferedTokenStream
{
    private const BUFFER_LIMIT = 50;

    /**
     * @var iterable<Token>
     */
    private iterable $tokens;

    private ?\Iterator $iterator = null;

    /**
     * @var Token[]
     */
    private array $buffer = [];

    private int $position = 0;

    public function __construct(iterable $tokens)
    {
        $this->tokens = $tokens;
    }

    private function initIterator(): void
    {
        if ($this->tokens instanceof \Iterator) {
            $this->iterator = $this->tokens;
        } else {
            $this->iterator = (function () {
                foreach ($this->tokens as $token) {
                    yield $token;
                }
            })();
        }

        $this->iterator->rewind();
    }

    private function fill(int $index): void
    {
        if ($this->iterator === null) {
            $this->initIterator();
        }

        while ($index >= count($this->buffer) && $this->iterator->valid()) {
            $this->buffer[] = $this->iterator->current();
            $this->iterator->next();
        }
    }

    private function trimBuffer(): void
    {
        if ($this->position > self::BUFFER_LIMIT) {
            $this->buffer = array_slice($this->buffer, $this->position);
            $this->position = 0;
        }
    }

    public function current(): ?Token
    {
        $this->fill($this->position);
        return $this->buffer[$this->position] ?? null;
    }

    public function next(): ?Token
    {
        $this->position++;
        $this->trimBuffer();
        return $this->current();
    }

    public function peek(int $offset = 1): ?Token
    {
        $index = $this->position + $offset;
        $this->fill($index);
        return $this->buffer[$index] ?? null;
    }

    public function match(TokenType $type): ?Token
    {
        $token = $this->current();

        if ($token !== null && $token->type === $type) {
            $this->next();
            return $token;
        }

        return null;
    }

    public function expect(TokenType $type): Token
    {
        $token = $this->current();

        if ($token === null || $token->type !== $type) {
            throw ParseException::expectedToken($type, $token);
        }

        $this->next();
        return $token;
    }

    public function isEOF(): bool
    {
        $token = $this->current();
        return $token === null || $token->type === TokenType::EOF;
    }

    public function cursorSignature(): string
    {
        $token = $this->current();
        if ($token === null) {
            return 'EOF';
        }

        return sprintf(
            '%d:%s:%s:%s',
            spl_object_id($token),
            $token->type->value,
            (string) ($token->line ?? '-'),
            (string) ($token->column ?? '-')
        );
    }
}
