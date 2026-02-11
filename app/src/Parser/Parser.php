<?php

namespace Compilador\Parser;

use Compilador\AST\IStmt;
use Compilador\AST\Program;

final class Parser
{
    private ProgramParser $programParser;

    public function __construct(
        BufferedTokenStream $tokens
    ) {
        $expressionParser = new ExpressionParser($tokens);
        $statementParser = new StatementParser($tokens, $expressionParser);
        $this->programParser = new ProgramParser($tokens, $statementParser);
    }

    public function parseProgram(): Program
    {
        return $this->programParser->parse();
    }

    /**
     * @return \Generator<int, IStmt>
     */
    public function parseProgramStream(): \Generator
    {
        return $this->programParser->parseStream();
    }
}
