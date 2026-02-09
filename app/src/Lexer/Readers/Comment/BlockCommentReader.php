<?php
namespace Compilador\Lexer\Readers\Comment;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerException;

final class BlockCommentReader implements ICommentReader
{
    public function canRead(IStream $stream): bool
    {
        return $stream->current() === '/' && $stream->peek() === '*';
    }

    public function skip(IStream $stream): void
    {
        $stream->advance(); // /
        $stream->advance(); // *

        while (!$stream->isAtEnd()) {
            if ($stream->current() === '*' && $stream->peek() === '/') {
                $stream->advance();
                $stream->advance();
                return;
            }
            $stream->advance();
        }

        throw new LexerException(
            'Comentário de bloco não fechado',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
