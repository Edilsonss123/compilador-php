<?php
namespace Compilador\Lexer\Readers;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Token;

final class ReaderChain
{
    /** @var IReaderChain[] */
    private array $readers = [];

    /**
     * Adiciona um reader à cadeia
     */
    public function add(IReaderChain ...$readers): void
    {
        $this->readers = array_merge($this->readers, $readers);
    }

    /**
     * Retorna todos os readers da cadeia
     *
     * @return IReaderChain[]
     */
    public function getAll(): array
    {
        return $this->readers;
    }

    /**
     * Tenta ler usando todos os readers em ordem.
     * Retorna o Token do primeiro reader que validar.
     *
     * @throws \Compilador\Lexer\LexerException
     * @throws \Compilador\Lexer\LexerInternalException
     */
    public function read(IStream $stream): Token
    {
        foreach ($this->readers as $reader) {
            if ($reader->valid($stream)) {
                return $reader->read($stream);
            }
        }

        throw new \LogicException('Nenhum reader conseguiu processar o stream');
    }
}
