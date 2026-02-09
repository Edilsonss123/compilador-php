<?php
namespace Compilador\Lexer\Readers\Skip;

use Compilador\Lexer\Input\IStream;

final class WhitespaceSkipReader implements ISkipReader
{
    public function canSkip(IStream $stream): bool
    {
        $char = $stream->current();
        return $char !== null && ctype_space($char);
    }

    public function skip(IStream $stream): void
    {
        while (true) {
            $char = $stream->current();
            if ($char === null || !ctype_space($char)) {
                return;
            }
            $stream->advance();
        }
    }
}
