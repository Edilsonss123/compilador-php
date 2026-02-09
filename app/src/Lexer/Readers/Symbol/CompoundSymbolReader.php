<?php
namespace Compilador\Lexer\Readers\Symbol;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;

final class CompoundSymbolReader implements IReader
{
    /** @var array<string, \Compilador\Lexer\TokenType> */
    private array $compoundSymbols;

    /**
     * @param array<string, \Compilador\Lexer\TokenType> $compoundSymbols
     */
    public function __construct(array $compoundSymbols)
    {
        $this->compoundSymbols = $compoundSymbols;
    }

    public function canRead(IStream $stream): bool
    {
        $char = $stream->current();
        if ($char === null) {
            return false;
        }

        $twoChar = $char . ($stream->peek() ?? '');
        return isset($this->compoundSymbols[$twoChar]);
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();

        $twoChar = $stream->current() . ($stream->peek() ?? '');
        if (!isset($this->compoundSymbols[$twoChar])) {
            throw new LexerException(
                "Símbolo composto inválido '{$twoChar}'",
                $line,
                $column
            );
        }

        $stream->advance();
        $stream->advance();

        return new Token($this->compoundSymbols[$twoChar], $twoChar, $line, $column);
    }
}
