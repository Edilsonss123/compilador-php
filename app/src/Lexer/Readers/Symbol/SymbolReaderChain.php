<?php
namespace Compilador\Lexer\Readers\Symbol;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\AbstractReaderChain;
use Compilador\Lexer\TokenType;

final class SymbolReaderChain extends AbstractReaderChain
{
    public const SYMBOLS = [
        '+' => TokenType::PLUS,
        '-' => TokenType::MINUS,
        '*' => TokenType::STAR,
        '/' => TokenType::SLASH,
        '%' => TokenType::MOD,
        '=' => TokenType::ASSIGN,
        '!' => TokenType::NOT,
        '<' => TokenType::LESS,
        '>' => TokenType::GREATER,
        '(' => TokenType::LPAREN,
        ')' => TokenType::RPAREN,
        '{' => TokenType::LBRACE,
        '}' => TokenType::RBRACE,
        '[' => TokenType::LBRACKET,
        ']' => TokenType::RBRACKET,
        ';' => TokenType::SEMICOLON,
        ',' => TokenType::COMMA,
    ];

    public const COMPOUND_SYMBOLS = [
        '==' => TokenType::EQUALS,
        '!=' => TokenType::NOT_EQUALS,
        '<=' => TokenType::LESS_EQUALS,
        '>=' => TokenType::GREATER_EQUALS,
        '&&' => TokenType::AND,
        '||' => TokenType::OR,
    ];
    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader de símbolo conseguiu processar a entrada';

    protected function buildReaders(): array
    {
        return [
            new CompoundSymbolReader(self::COMPOUND_SYMBOLS),
            new SingleSymbolReader(self::SYMBOLS),
        ];
    }

    public function valid(IStream $stream): bool
    {
        $char = $stream->current();
        if ($char === null) {
            return false;
        }

        if (isset(self::SYMBOLS[$char])) {
            return true;
        }

        $twoChar = $char . ($stream->peek() ?? '');
        return isset(self::COMPOUND_SYMBOLS[$twoChar]);
    }
}
