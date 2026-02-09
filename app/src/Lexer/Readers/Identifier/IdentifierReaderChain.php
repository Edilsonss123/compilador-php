<?php
namespace Compilador\Lexer\Readers\Identifier;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Readers\IReaderChain;
use Compilador\Lexer\Token;

final class IdentifierReaderChain implements IReaderChain
{
    /** @var IReader[] */
    private array $readers = [];

    public function __construct()
    {
        $readers = [
            new IdentifierReader,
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
        return $char !== null && (ctype_alpha($char) || $char === '_');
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
            'Nenhum Reader de identificador conseguiu processar a entrada',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
