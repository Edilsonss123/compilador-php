<?php
namespace Compilador\Lexer\Readers\Skip;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;

final class SkipReaderChain
{
    /** @var ISkipReader[] */
    private array $readers = [];

    /**
     * @param ISkipReader[] $readers
     */
    public function __construct(array $readers = [])
    {
        foreach ($readers as $reader) {
            $this->add($reader);
        }
    }

    public function add(ISkipReader $reader): void
    {
        $this->readers[] = $reader;
    }

    public function skipOnce(IStream $stream): bool
    {
        foreach ($this->readers as $reader) {
            if ($reader->canSkip($stream)) {
                $reader->skip($stream);
                return true;
            }
        }

        return false;
    }

    public function skipAll(IStream $stream): void
    {
        while ($this->skipOnce($stream)) {
        }
    }

    public function assertCanSkip(IStream $stream): void
    {
        if ($this->skipOnce($stream)) {
            return;
        }

        throw new LexerInternalException(
            'Nenhum SkipReader conseguiu processar a entrada',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
