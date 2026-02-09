<?php
namespace Compilador\Lexer\Input;

use Compilador\Lexer\LexerInternalException;
use SplFileObject;

final class FileCharStream implements IStream
{
    private const NEW_LINE = "\n";

    private int $position = 0;
    private int $line = 1;
    private int $column = 1;
    private ?string $currentLine = null;

    public function __construct(
        private readonly SplFileObject $file
    ) {
        $this->file->rewind();
        $this->loadNextLine();
    }

    private function loadNextLine(): void
    {
        if ($this->file->eof()) {
            $this->currentLine = null;
            return;
        }

        $this->currentLine = rtrim($this->file->fgets(), "\r\n");
        $this->position = 0;
    }

    public function current(): ?string
    {
        if ($this->currentLine === null) {
            return null;
        }

        return $this->position < strlen($this->currentLine)
            ? $this->currentLine[$this->position]
            : self::NEW_LINE; // considera fim da linha como "\n"
    }

    public function peek(int $offset = 1): ?string
    {
        if ($this->currentLine === null) {
            return null;
        }

        $pos = $this->position + $offset;

        if ($pos < strlen($this->currentLine)) {
            return $this->currentLine[$pos];
        }

        // próximo caractere é a nova linha
        if ($pos === strlen($this->currentLine)) {
            return self::NEW_LINE;
        }

        // além do fim da linha, tenta olhar para a próxima linha
        $currentPos = $this->file->key();
        $this->file->next();
        $nextLine = $this->file->eof() ? null : rtrim($this->file->current(), "\r\n");
        $this->file->seek($currentPos); // volta o ponteiro

        if ($nextLine === null) {
            return null;
        }

        $remaining = $pos - strlen($this->currentLine);
        return $remaining - 1 < strlen($nextLine) ? $nextLine[$remaining - 1] : self::NEW_LINE;
    }

    public function advance(): void
    {
        if ($this->currentLine === null) {
            throw new LexerInternalException('advance() chamado após EOF', $this->line, $this->column);
        }

        if ($this->position < strlen($this->currentLine)) {
            $this->position++;
            $this->column++;
        } else {
            // fim da linha
            $this->line++;
            $this->column = 1;
            $this->loadNextLine();
        }
    }

    public function isAtEnd(): bool
    {
        return $this->currentLine === null;
    }

    public function getLine(): int
    {
        return $this->line;
    }

    public function getColumn(): int
    {
        return $this->column;
    }
}
