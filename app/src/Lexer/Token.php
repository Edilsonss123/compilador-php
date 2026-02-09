<?php

namespace Compilador\Lexer;

final class Token
{
    public function __construct(
        public readonly TokenType $type,
        public readonly ?string $value=null,
        public readonly ?int $line=null,
        public readonly ?int $column=null
    ) {
    }

    public function __toString()
    {
        $value = $this->value !== null ? json_encode($this->value) : 'null';

        return sprintf(
            'Token(type=%s, value=%s, line=%s, column=%s)',
            $this->type->value,
            $value,
            $this->line ?? '-',
            $this->column ?? '-'
        );
    }
}
