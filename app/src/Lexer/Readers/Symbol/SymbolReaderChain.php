<?php
namespace Compilador\Lexer\Readers\Symbol;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Readers\IReaderChain;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class SymbolReaderChain implements IReaderChain
{
    public const SYMBOLS = [
        '+' => TokenType::PLUS,
        '-' => TokenType::MINUS,
        '*' => TokenType::STAR,
        '/' => TokenType::SLASH,
        '=' => TokenType::ASSIGN,
        '<' => TokenType::LESS,
        '>' => TokenType::GREATER,
        '(' => TokenType::LPAREN,
        ')' => TokenType::RPAREN,
        '{' => TokenType::LBRACE,
        '}' => TokenType::RBRACE,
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

    /** @var IReader[] */
    private array $readers = [];

    public function __construct()
    {
        $readers = [
            new CompoundSymbolReader(self::COMPOUND_SYMBOLS),
            new SingleSymbolReader(self::SYMBOLS),
        ];

        foreach ($readers as $reader) {
            if (!$reader instanceof IReader) {
                throw new \InvalidArgumentException(
                    'Todos os readers devem implementar IReader: ' . $reader
                );
            }
        }

        $this->readers = $readers;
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

    public function tryRead(IStream $stream): ?Token
    {
        foreach ($this->readers as $reader) {
            if ($reader->canRead($stream)) {
                return $reader->read($stream);
            }
        }

        return null;
    }

    public function read(IStream $stream): Token
    {
        $token = $this->tryRead($stream);
        if ($token) {
            return $token;
        }

        throw new LexerInternalException(
            'Nenhum Reader de símbolo conseguiu processar a entrada',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
