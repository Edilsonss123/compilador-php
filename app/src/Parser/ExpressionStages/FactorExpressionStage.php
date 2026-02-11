<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\Lexer\TokenType;

final class FactorExpressionStage extends AbstractBinaryExpressionStage
{
    protected function operators(): array
    {
        return [
            TokenType::STAR,
            TokenType::SLASH,
            TokenType::MOD,
        ];
    }
}
