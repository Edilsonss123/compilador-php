<?php
namespace Compilador\Lexer\Readers\Comment;

use Compilador\Lexer\Input\IStream;

interface ICommentReader
{
    public function canRead(IStream $stream): bool;

    /**
     * Consome o comentário do stream.
     *
     * @throws \Compilador\Lexer\LexerException
     */
    public function skip(IStream $stream): void;
}
