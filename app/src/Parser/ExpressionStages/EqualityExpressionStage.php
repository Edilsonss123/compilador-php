<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\Lexer\TokenType;

final class EqualityExpressionStage extends AbstractBinaryExpressionStage
{
    protected function operators(): array
    {
        return [
            TokenType::EQUALS,
            TokenType::NOT_EQUALS,
        ];
    }
}
