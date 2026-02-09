<?php
namespace Compilador\Lexer\Readers;

use Compilador\Lexer\Input\IStream;
use Compilador\Lexer\Token;

interface IReaderChain
{
    /**
     * Retorna se o reader consegue processar o próximo token do stream
     */
    public function valid(IStream $stream): bool;

    /**
     * Tenta ler um token do stream.
     * Retorna null se nenhum leitor conseguir.
     *
     * @throws \Compilador\Lexer\LexerException Em casos graves de leitura
     * @throws \Compilador\Lexer\LexerInternalException Em erros internos do lexer
     */
    public function tryRead(IStream $stream): ?Token;

    /**
     * Tenta ler a partir do estado atual do stream
     *
     * @throws \Compilador\Lexer\LexerException
     * @throws \Compilador\Lexer\LexerInternalException
     */
    public function read(IStream $stream): Token;
}
