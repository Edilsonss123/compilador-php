<?php
namespace Compilador\Lexer\Readers\String;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Readers\IReaderChain;
use Compilador\Lexer\Token;

final class StringReaderChain implements IReaderChain
{
    /** @var IReader[] */
    private array $readers = [];

    public function __construct()
    {
        $readers = [
            new DoubleQuoteStringReader,
            new SingleQuoteStringReader,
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
        return $char === '"' || $char === "'";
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
            'Nenhum Reader de string conseguiu processar a entrada',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
