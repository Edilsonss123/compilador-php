<?php
namespace Compilador\Lexer\Readers;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Token;

abstract class AbstractReaderChain implements IReaderChain
{
    /** @var IReader[] */
    protected array $readers = [];

    protected const INTERNAL_ERROR_MESSAGE = 'Nenhum Reader conseguiu processar a entrada';

    public function __construct()
    {
        $readers = $this->buildReaders();

        foreach ($readers as $reader) {
            if (!$reader instanceof IReader) {
                throw new \InvalidArgumentException(
                    'Todos os readers devem implementar IReader: ' . $reader
                );
            }
        }

        $this->readers = $readers;
    }

    /**
     * @return IReader[]
     */
    abstract protected function buildReaders(): array;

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
        if ($token !== null) {
            return $token;
        }

        throw new LexerInternalException(
            static::INTERNAL_ERROR_MESSAGE,
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
