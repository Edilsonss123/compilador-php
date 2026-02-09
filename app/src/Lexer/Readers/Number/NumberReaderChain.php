<?php
namespace Compilador\Lexer\Readers\Number;

use Compilador\Lexer\LexerInternalException;
use Compilador\Lexer\Readers\IReader;
use Compilador\Lexer\Token;
use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Readers\IReaderChain;
use Compilador\Lexer\Readers\Number\BinaryNumberReader;
use Compilador\Lexer\Readers\Number\DecimalNumberReader;
use Compilador\Lexer\Readers\Number\HexNumberReader;
use Compilador\Lexer\Readers\Number\OctalNumberReader;

final class NumberReaderChain implements IReaderChain
{
    /** @var IReader[] */
    private array $readers = [];

    /**
     * @param IReader[] $readers
     */
    public function __construct()
    {
        $readers = [
            new HexNumberReader,
            new BinaryNumberReader,
            new OctalNumberReader,
            new DecimalNumberReader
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
        return ctype_digit($stream->current());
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
            'Nenhum Readers conseguiu processar a entrada',
            $stream->getLine(),
            $stream->getColumn()
        );
    }
}
