<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\IExpr;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\IExpressionRule;
use Compilador\Parser\ParseException;

final class PrimaryExpressionStage implements IExpressionStage
{
    /**
     * @param IExpressionRule[] $rules
     */
    public function __construct(
        private BufferedTokenStream $tokens,
        private array $rules
    ) {}

    public function parse(): IExpr
    {
        foreach ($this->rules as $rule) {
            $expr = $rule->parse($this->tokens);
            if ($expr !== null) {
                return $expr;
            }
        }

        $token = $this->tokens->current();
        if ($token === null) {
            throw new ParseException('Expressão inválida: encontrado EOF');
        }

        throw new ParseException(
            sprintf('Expressão inválida: encontrado %s', $token->type->value)
        );
    }
}
