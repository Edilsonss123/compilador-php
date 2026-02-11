<?php
namespace Compilador\Lexer;

enum TokenType: string
{
    // =========================
    // Literais
    // =========================
    case IDENTIFIER = 'IDENTIFIER';
    case NUMBER     = 'NUMBER';
    case STRING     = 'STRING';

    // =========================
    // Operadores aritméticos
    // =========================
    case PLUS   = 'PLUS';    // +
    case MINUS  = 'MINUS';   // -
    case STAR   = 'STAR';    // *
    case SLASH  = 'SLASH';   // /
    case MOD    = 'MOD';     // %

    // =========================
    // Operadores de atribuição
    // =========================
    case ASSIGN = 'ASSIGN';  // =

    // =========================
    // Operadores de comparação
    // =========================
    case EQUALS        = 'EQUALS';        // ==
    case NOT_EQUALS    = 'NOT_EQUALS';    // \!=
    case LESS          = 'LESS';          // <
    case LESS_EQUALS   = 'LESS_EQUALS';   // <=
    case GREATER       = 'GREATER';       // >
    case GREATER_EQUALS= 'GREATER_EQUALS';// >=

    // =========================
    // Operadores lógicos
    // =========================
    case AND = 'AND'; // && ou AND
    case OR  = 'OR';  // || ou OR
    case NOT = 'NOT'; // \!

    // =========================
    // Delimitadores / Símbolos
    // =========================
    case LPAREN    = 'LPAREN';    // (
    case RPAREN    = 'RPAREN';    // )
    case LBRACE    = 'LBRACE';    // {
    case RBRACE    = 'RBRACE';    // }
    case COMMA     = 'COMMA';     // ,
    case SEMICOLON = 'SEMICOLON'; // ;
    case LBRACKET  = 'LBRACKET';  // [
    case RBRACKET  = 'RBRACKET';  // ]

    // =========================
    // Palavras-chave (keywords)
    // =========================
    case IF     = 'IF';
    case ELSE   = 'ELSE';
    case WHILE  = 'WHILE';
    case FOR    = 'FOR';
    case FOREACH = 'FOREACH';
    case RETURN = 'RETURN';
    case ECHO   = 'ECHO';
    case TRUE   = 'TRUE';
    case FALSE  = 'FALSE';
    case NULL   = 'NULL';
    case INITIAL = 'INITIAL';
    case FINISH  = 'FINISH';
    case T_FUNCTION = 'FUNCTION';
    case T_CLASS    = 'CLASS';

    // =========================
    // Controle
    // =========================
    case EOF = 'EOF';
}
