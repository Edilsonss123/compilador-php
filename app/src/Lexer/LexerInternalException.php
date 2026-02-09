<?php

namespace Compilador\Lexer;

final class LexerInternalException extends \LogicException
{
        public function __construct(
        string $message,
        public int $line,
        public readonly ?int $column = null
    ) {
        parent::__construct($message);
    }

    public function __toString(): string
    {
        if ($this->line !== null && $this->column !== null) {
            return sprintf(
                "Erro léxico em %d:%d - %s",
                $this->line,
                $this->column,
                $this->getMessage()
            );
        }

        return "Erro léxico - " . $this->getMessage();
    }
}
