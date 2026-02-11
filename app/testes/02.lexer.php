<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Compilador\Lexer\Input\FileCharStream;
use Compilador\Lexer\Lexer;
use Compilador\Lexer\Readers\ReaderPipeline;

$pipeline = new ReaderPipeline();

$arquivos = [
    __DIR__ . '/data/teste-lexer-1.txt',
    __DIR__ . '/data/teste-lexer-error.txt'
];

foreach ($arquivos as $key => $file) {
    // $source = file_get_contents($file);
    // $stream = new SourceCharStream($source);
    $stream = new FileCharStream(new SplFileObject($file));
    $lexer = new Lexer($stream, $pipeline);
    foreach ($lexer->tokenize() as $token) {
        echo $token, PHP_EOL;
    }
    echo PHP_EOL.PHP_EOL.PHP_EOL;
    echo "============================================ #### ============================================";
    echo PHP_EOL.PHP_EOL.PHP_EOL;
}
