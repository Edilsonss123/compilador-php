<?php
namespace Compilador\Lexer\Readers\Comment;

use Compilador\Lexer\Input\IStream;

final class LineCommentReader implements ICommentReader
{
    private const NEW_LINE = "\n";

    public function canRead(IStream $stream): bool
    {
        return $stream->current() === '/' && $stream->peek() === '/';
    }

    public function skip(IStream $stream): void
    {
        $stream->advance(); // /
        $stream->advance(); // /

        while (true) {
            $char = $stream->current();
            if ($char === null) {
                return;
            }
            if ($char === self::NEW_LINE) {
                $stream->advance();
                return;
            }
            $stream->advance();
        }
    }
}
