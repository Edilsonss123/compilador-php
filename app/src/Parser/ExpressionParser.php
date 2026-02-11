<?php

namespace Compilador\Parser;

use Compilador\AST\IExpr;
use Compilador\Parser\ExpressionStages\AssignmentExpressionStage;
use Compilador\Parser\ExpressionStages\CallExpressionStage;
use Compilador\Parser\ExpressionStages\ComparisonExpressionStage;
use Compilador\Parser\ExpressionStages\EqualityExpressionStage;
use Compilador\Parser\ExpressionStages\FactorExpressionStage;
use Compilador\Parser\ExpressionStages\IExpressionStage;
use Compilador\Parser\ExpressionStages\LogicAndExpressionStage;
use Compilador\Parser\ExpressionStages\LogicOrExpressionStage;
use Compilador\Parser\ExpressionStages\PrimaryExpressionStage;
use Compilador\Parser\ExpressionStages\TermExpressionStage;
use Compilador\Parser\ExpressionStages\UnaryExpressionStage;
use Compilador\Parser\ExpressionRules\BooleanExpressionRule;
use Compilador\Parser\ExpressionRules\GroupingExpressionRule;
use Compilador\Parser\ExpressionRules\IdentifierExpressionRule;
use Compilador\Parser\ExpressionRules\NullExpressionRule;
use Compilador\Parser\ExpressionRules\NumberExpressionRule;
use Compilador\Parser\ExpressionRules\StringExpressionRule;

final class ExpressionParser
{
    /**
     * @var IExpressionRule[]
     */
    private array $rules = [];
    private IExpressionStage $entryPoint;

    public function __construct(
        private BufferedTokenStream $tokens
    ) {
        $this->rules = [
            new GroupingExpressionRule($this),
            new NumberExpressionRule,
            new StringExpressionRule,
            new BooleanExpressionRule,
            new NullExpressionRule,
            new IdentifierExpressionRule,
        ];

        $primary = new PrimaryExpressionStage($this->tokens, $this->rules);
        $call = new CallExpressionStage($this->tokens, $primary, fn () => $this->parse());
        $unary = new UnaryExpressionStage($this->tokens, $call);
        $factor = new FactorExpressionStage($this->tokens, $unary);
        $term = new TermExpressionStage($this->tokens, $factor);
        $comparison = new ComparisonExpressionStage($this->tokens, $term);
        $equality = new EqualityExpressionStage($this->tokens, $comparison);
        $logicAnd = new LogicAndExpressionStage($this->tokens, $equality);
        $logicOr = new LogicOrExpressionStage($this->tokens, $logicAnd);

        $this->entryPoint = new AssignmentExpressionStage(
            $this->tokens,
            $logicOr,
            fn () => $this->entryPoint->parse()
        );
    }

    public function parse(): IExpr
    {
        return $this->entryPoint->parse();
    }
}
