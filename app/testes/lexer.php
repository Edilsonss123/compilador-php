<?php

use Compilador\Lexer\Input\FileCharStream;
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

$readerChain = new ReaderChain();
$readerChain->add(
    new NumberReaderChain,
    new StringReaderChain,
    new SymbolReaderChain,
    new IdentifierReaderChain,
);
$skipReaderChain = new SkipReaderChain([
    new WhitespaceSkipReader,
    new CommentReaderChain,
]);

$arquivos = [
    __DIR__ . '/data/teste-lexer-1.txt',
    // __DIR__ . '/data/teste-lexer-error.txt'
];

foreach ($arquivos as $key => $file) {
    // $source = file_get_contents($file);
    // $stream = new SourceCharStream($source);
    $stream = new FileCharStream(new SplFileObject($file));
    $lexer = new Lexer($stream, $readerChain, $skipReaderChain);
    foreach ($lexer->tokenize() as $token) {
        echo $token, PHP_EOL;
    }
    echo PHP_EOL.PHP_EOL.PHP_EOL;
    echo "============================================ #### ============================================";
    echo PHP_EOL.PHP_EOL.PHP_EOL;
}