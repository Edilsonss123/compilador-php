<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\AST\AssignmentExpr;
use Compilador\AST\IExpr;
use Compilador\AST\Expression\IdentifierExpression;
use Compilador\Lexer\TokenType;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\ParseException;

final class AssignmentExpressionStage implements IExpressionStage
{
    /**
     * @param callable(): IExpr $parseAssignment
     */
    public function __construct(
        private BufferedTokenStream $tokens,
        private IExpressionStage $logicOr,
        private $parseAssignment
    ) {}

    public function parse(): IExpr
    {
        $expr = $this->logicOr->parse();

        $token = $this->tokens->current();
        if ($token !== null && $token->type === TokenType::ASSIGN) {
            $this->tokens->next();

            if (!$expr instanceof IdentifierExpression) {
                throw new ParseException('Atribuição inválida');
            }

            $value = ($this->parseAssignment)();
            return new AssignmentExpr($expr, $value);
        }

        return $expr;
    }
}
