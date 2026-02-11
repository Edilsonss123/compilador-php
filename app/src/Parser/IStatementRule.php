<?php

namespace Compilador\Parser;

use Compilador\AST\IStmt;

interface IStatementRule
{
    public function parse(StatementParser $parser): ?IStmt;
}
