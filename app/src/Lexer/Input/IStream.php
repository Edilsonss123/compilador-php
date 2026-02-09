<?php
namespace Compilador\Lexer\Input;

interface IStream
{
    public function current(): ?string;
    public function peek(int $offset = 1): ?string;
    public function advance(): void;
    public function isAtEnd(): bool;

    public function getLine(): int;
    public function getColumn(): int;
}
