<?php
namespace Compilador\Lexer;

final class LexerError extends \Exception
{
    public function __construct(
        public readonly string $message,
        public readonly int $line,
        public readonly int $column,
    ) {}
}
