<?php

namespace Compilador\Parser\ExpressionStages;

use Compilador\Lexer\TokenType;

final class LogicAndExpressionStage extends AbstractBinaryExpressionStage
{
    protected function operators(): array
    {
        return [
            TokenType::AND,
        ];
    }
}
