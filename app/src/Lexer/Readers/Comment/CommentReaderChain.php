<?php
namespace Compilador\Lexer\Readers\Comment;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\Skip\ISkipReader;

final class CommentReaderChain implements ISkipReader
{
    private const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader de comentário conseguiu processar a entrada';

    /** @var ICommentReader[] */
    private array $readers = [];

    public function __construct()
    {
        $readers = [
            new LineCommentReader,
            new BlockCommentReader,
        ];

        foreach ($readers as $reader) {
            if (!$reader instanceof ICommentReader) {
                throw new \InvalidArgumentException(
                    'Todos os readers devem implementar ICommentReader: ' . $reader
                );
            }
        }

        $this->readers = $readers;
    }

    public function canSkip(IStream $stream): bool
    {
        return $this->valid($stream);
    }

    public function valid(IStream $stream): bool
    {
        foreach ($this->readers as $reader) {
            if ($reader->canRead($stream)) {
                return true;
            }
        }

        return false;
    }

    public function skip(IStream $stream): void
    {
        foreach ($this->readers as $reader) {
            if ($reader->canRead($stream)) {
                $reader->skip($stream);
                return;
            }
        }

        throw new LexerInternalException(
            self::INTERNAL_ERROR_MESSAGE,
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
