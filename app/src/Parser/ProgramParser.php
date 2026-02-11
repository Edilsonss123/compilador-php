<?php

namespace Compilador\Parser;

use Compilador\AST\FinishStmt;
use Compilador\AST\IStmt;
use Compilador\AST\InitialStmt;
use Compilador\AST\Program;
use Compilador\Lexer\TokenType;

final class ProgramParser
{
    public function __construct(
        private BufferedTokenStream $tokens,
        private StatementParser $statementParser
    ) {}

    public function parse(): Program
    {
        $stream = $this->parseStream();
        $first = $stream->current();
        if (!$first instanceof InitialStmt) {
            throw ParseException::unexpectedEof('esperado INITIAL no início do programa');
        }

        $stream->next();
        $statements = [];
        $finish = null;

        while ($stream->valid()) {
            $node = $stream->current();
            if ($node instanceof FinishStmt) {
                $finish = $node;
                $stream->next();
                break;
            }

            if ($node instanceof IStmt) {
                $statements[] = $node;
            }

            $stream->next();
        }

        if (!$finish instanceof FinishStmt) {
            throw ParseException::unexpectedEof('esperado FINISH ao final do programa');
        }

        return new Program($first, $statements, $finish);
    }

    /**
     * Stream de parsing para reduzir uso de memória em entradas grandes.
     *
     * Ordem emitida: InitialStmt, Statement*, FinishStmt
     *
     * @return \Generator<int, IStmt>
     */
    public function parseStream(): \Generator
    {
        if ($this->tokens->isEOF()) {
            throw ParseException::unexpectedEof('esperado INITIAL no início do programa');
        }

        yield $this->statementParser->parseInitialBoundary();

        while (!$this->tokens->isEOF() && $this->tokens->current()?->type !== TokenType::FINISH) {
            yield $this->statementParser->parseStatement();
        }

        if ($this->tokens->isEOF()) {
            throw ParseException::unexpectedEof('esperado FINISH ao final do programa');
        }

        yield $this->statementParser->parseFinishBoundary();

        if (!$this->tokens->isEOF()) {
            $token = $this->tokens->current();
            if ($token !== null) {
                throw ParseException::unexpectedToken($token, 'nenhum token é permitido após FINISH');
            }
        }
    }
}
