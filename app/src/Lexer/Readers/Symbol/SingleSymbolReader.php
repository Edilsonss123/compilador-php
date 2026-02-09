<?php
namespace Compilador\Lexer\Readers\Symbol;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;

final class SingleSymbolReader implements IReader
{
    /** @var array<string, \Compilador\Lexer\TokenType> */
    private array $symbols;

    /**
     * @param array<string, \Compilador\Lexer\TokenType> $symbols
     */
    public function __construct(array $symbols)
    {
        $this->symbols = $symbols;
    }

    public function canRead(IStream $stream): bool
    {
        $char = $stream->current();
        return $char !== null && isset($this->symbols[$char]);
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();

        $char = $stream->current();
        if ($char === null || !isset($this->symbols[$char])) {
            throw new LexerException(
                "Símbolo inválido '{$char}'",
                $line,
                $column
            );
        }

        $stream->advance();

        return new Token($this->symbols[$char], $char, $line, $column);
    }
}
