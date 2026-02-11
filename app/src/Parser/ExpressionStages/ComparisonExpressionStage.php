<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\Lexer\TokenType;

final class ComparisonExpressionStage extends AbstractBinaryExpressionStage
{
    protected function operators(): array
    {
        return [
            TokenType::GREATER,
            TokenType::GREATER_EQUALS,
            TokenType::LESS,
            TokenType::LESS_EQUALS,
        ];
    }
}
