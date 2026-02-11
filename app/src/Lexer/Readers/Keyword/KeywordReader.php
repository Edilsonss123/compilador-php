<?php
namespace Compilador\Lexer\Readers\Keyword;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

final class KeywordReader implements IReader
{
    private const KEYWORDS = [
        'class'    => TokenType::T_CLASS,
        'function' => TokenType::T_FUNCTION,
        'if'       => TokenType::IF,
        'else'     => TokenType::ELSE,
        'while'    => TokenType::WHILE,
        'for'      => TokenType::FOR,
        'foreach'  => TokenType::FOREACH,
        'return'   => TokenType::RETURN,
        'echo'     => TokenType::ECHO,
        'initial'=> TokenType::INITIAL,
        'finish' => TokenType::FINISH,
        'and'      => TokenType::AND,
        'or'       => TokenType::OR,
        'true'     => TokenType::TRUE,
        'false'    => TokenType::FALSE,
        'null'     => TokenType::NULL,
    ];

    public function canRead(IStream $stream): bool
    {
        $char = $stream->current();
        if ($char === null || !ctype_alpha($char)) {
            return false;
        }

        $word = $this->peekWord($stream);
        return isset(self::KEYWORDS[mb_strtolower($word)]);
    }

    public function read(IStream $stream): Token
    {
        $line = $stream->getLine();
        $column = $stream->getColumn();

        $word = '';
        while (($c = $stream->current()) !== null && ctype_alpha($c)) {
            $word .= $c;
            $stream->advance();
        }

        $lower = mb_strtolower($word);

        return new Token(
            self::KEYWORDS[$lower],
            $word,
            $line,
            $column
        );
    }

    private function peekWord(IStream $stream): string
    {
        $word = '';
        $pos = 0;

        while (($c = $stream->peek($pos)) !== null && ctype_alpha($c)) {
            $word .= $c;
            $pos++;
        }

        return $word;
    }
}
