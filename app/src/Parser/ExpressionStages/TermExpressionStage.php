<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\Lexer\TokenType;

final class TermExpressionStage extends AbstractBinaryExpressionStage
{
    protected function operators(): array
    {
        return [
            TokenType::PLUS,
            TokenType::MINUS,
        ];
    }
}
