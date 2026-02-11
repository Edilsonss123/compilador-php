<?php

namespace Compilador\Parser;

use Compilador\AST\BlockStmt;
use Compilador\AST\FinishStmt;
use Compilador\AST\IStmt;
use Compilador\AST\InitialStmt;
use Compilador\Lexer\TokenType;
use Compilador\Parser\StatementRules\BlockStatementRule;
use Compilador\Parser\StatementRules\ClassDeclStatementRule;
use Compilador\Parser\StatementRules\EchoStatementRule;
use Compilador\Parser\StatementRules\ExpressionStatementRule;
use Compilador\Parser\StatementRules\ForStatementRule;
use Compilador\Parser\StatementRules\FunctionDeclStatementRule;
use Compilador\Parser\StatementRules\IfStatementRule;
use Compilador\Parser\StatementRules\InitialStatementRule;
use Compilador\Parser\StatementRules\FinishStatementRule;
use Compilador\Parser\StatementRules\ReturnStatementRule;
use Compilador\Parser\StatementRules\WhileStatementRule;

final class StatementParser
{
    /**
     * @var IStatementRule[]
     */
    private array $rules = [];
    private BlockParser $blockParser;
    private InitialStatementRule $initialRule;
    private FinishStatementRule $finishRule;

    public function __construct(
        private BufferedTokenStream $tokens,
        private ExpressionParser $expressionParser
    ) {
        $this->blockParser = new BlockParser($this->tokens, $this);
        $this->initialRule = new InitialStatementRule;
        $this->finishRule = new FinishStatementRule;

        $this->rules = [
            new BlockStatementRule,
            new IfStatementRule,
            new WhileStatementRule,
            new ForStatementRule,
            new ReturnStatementRule,
            new FunctionDeclStatementRule,
            new ClassDeclStatementRule,
            new EchoStatementRule,
            new ExpressionStatementRule,
        ];
    }

    public function parseStatement(): IStmt
    {
        $token = $this->tokens->current();
        if ($token === null) {
            throw ParseException::unexpectedEof('esperado statement');
        }

        $before = $this->tokens->cursorSignature();
        $attempted = [];

        foreach ($this->rules as $rule) {
            $attempted[] = $this->ruleName($rule);
            $statement = $rule->parse($this);
            if ($statement !== null) {
                if ($this->tokens->cursorSignature() === $before) {
                    throw ParseException::unexpectedToken(
                        $token,
                        sprintf('regra %s retornou statement sem consumir tokens', $this->ruleName($rule))
                    );
                }

                return $statement;
            }
        }

        throw ParseException::unexpectedToken(
            $token,
            'statement inesperado; regras tentadas: ' . implode(', ', $attempted)
        );
    }

    public function parseInitialBoundary(): InitialStmt
    {
        $statement = $this->initialRule->parse($this);
        if ($statement instanceof InitialStmt) {
            return $statement;
        }

        throw ParseException::expectedToken(
            TokenType::INITIAL,
            $this->tokens->current(),
            'início do programa'
        );
    }

    public function parseFinishBoundary(): FinishStmt
    {
        $statement = $this->finishRule->parse($this);
        if ($statement instanceof FinishStmt) {
            return $statement;
        }

        throw ParseException::expectedToken(
            TokenType::FINISH,
            $this->tokens->current(),
            'fim do programa'
        );
    }

    public function parseBlock(): BlockStmt
    {
        return $this->blockParser->parse();
    }

    public function tokens(): BufferedTokenStream
    {
        return $this->tokens;
    }

    public function expressions(): ExpressionParser
    {
        return $this->expressionParser;
    }

    public function blocks(): BlockParser
    {
        return $this->blockParser;
    }

    private function ruleName(IStatementRule $rule): string
    {
        $fqcn = $rule::class;
        $parts = explode('\\', $fqcn);
        return end($parts) ?: $fqcn;
    }
}
