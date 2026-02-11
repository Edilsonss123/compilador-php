<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Compilador\Lexer\Input\FileCharStream;
use Compilador\Lexer\Lexer;
use Compilador\Lexer\Readers\ReaderPipeline;
use Compilador\Parser\BufferedTokenStream;
use Compilador\Parser\Parser;

$pipeline = new ReaderPipeline();

$arquivos = [
    // __DIR__ . '/data/teste-parser-1.txt',
    __DIR__ . '/data/teste-lexer-1.txt'
];

foreach ($arquivos as $key => $file) {
    $charStream = new FileCharStream(new SplFileObject($file));

    $lexer = new Lexer($charStream, $pipeline);
    $tokenStream = new BufferedTokenStream($lexer->tokenize());
    $parser = new Parser($tokenStream);

    $ast = $parser->parseProgram();
    var_dump($ast);
}



/* $tokens = [
    new Token(TokenType::LPAREN, "("),
    new Token(TokenType::NUMBER, 42),
    new Token(TokenType::RPAREN, ")"),
    new Token(TokenType::STAR, "*"),
    new Token(TokenType::NUMBER, 2),
    new Token(TokenType::EOF),
];

$stream = new BufferedTokenStream($tokens);
$parser = new ExpressionParser($stream);

$ast = $parser->parse();
var_dump($ast);
 */
