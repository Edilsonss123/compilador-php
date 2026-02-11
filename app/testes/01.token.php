<?php


use Compilador\Lexer\Token;
use Compilador\Lexer\TokenType;

$tokens =[
    new Token(TokenType::IDENTIFIER, 'a'),
    new Token(TokenType::EQUALS),
    new Token(TokenType::NUMBER, 10),
    new Token(TokenType::EOF),
];

foreach ($tokens as $token) {
    echo $token, PHP_EOL;
}
