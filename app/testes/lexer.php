<?php

use Compilador\Lexer\Input\SourceCharStream;
use Compilador\Lexer\Lexer;
use Compilador\Lexer\Readers\Comment\CommentReaderChain;
use Compilador\Lexer\Readers\Identifier\IdentifierReaderChain;
use Compilador\Lexer\Readers\Number\NumberReaderChain;
use Compilador\Lexer\Readers\ReaderChain;
use Compilador\Lexer\Readers\Skip\SkipReaderChain;
use Compilador\Lexer\Readers\Skip\WhitespaceSkipReader;
use Compilador\Lexer\Readers\String\StringReaderChain;
use Compilador\Lexer\Readers\Symbol\SymbolReaderChain;

$source = file_get_contents(__DIR__ . '/data/teste-lexer-1.txt');
$stream = new SourceCharStream($source);
$readerChain = new ReaderChain();
$readerChain->add(
    new NumberReaderChain,
    new StringReaderChain,
    new IdentifierReaderChain,
    new SymbolReaderChain
);
$skipReaderChain = new SkipReaderChain([
    new WhitespaceSkipReader,
    new CommentReaderChain,
]);

$lexer = new Lexer($stream, $readerChain, $skipReaderChain);
foreach ($lexer->tokenize() as $token) {
    echo $token, PHP_EOL;
}
