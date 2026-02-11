# Regras do Lexer do Compilador

Este documento descreve as regras de tokenização definidas até o momento para o lexer do compilador.

---

## 1. Tokens Básicos

### 1.1 Símbolos
O lexer reconhece os seguintes símbolos:

| Símbolo | TokenType    |
|---------|--------------|
| `+`     | PLUS         |
| `-`     | MINUS        |
| `*`     | STAR         |
| `/`     | SLASH        |
| `=`     | ASSIGN       |
| `<`     | LESS         |
| `>`     | GREATER      |
| `(`     | LPAREN       |
| `)`     | RPAREN       |
| `{`     | LBRACE       |
| `}`     | RBRACE       |
| `;`     | SEMICOLON    |
| `,`     | COMMA        |

### 1.2 Símbolos Compostos
Símbolos compostos reconhecidos:

| Símbolo | TokenType        |
|---------|-----------------|
| `==`    | EQUALS          |
| `!=`    | NOT_EQUALS      |
| `<=`    | LESS_EQUALS     |
| `>=`    | GREATER_EQUALS  |
| `&&`    | AND             |
| `AND`/`and`   | AND       |
| `||`    | OR              |
| `OR`/`or`    | OR         |

---

## 2. Palavras-chave

O lexer reconhece as seguintes palavras-chave (case-insensitive):

| Palavra | TokenType |
|---------|-----------|
| `if`    | IF        |
| `else`  | ELSE      |
| `while` | WHILE     |
| `for`   | FOR       |
| `foreach` | FOREACH |
| `return`| RETURN    |
| `true`  | TRUE      |
| `false` | FALSE     |
| `null`  | NULL      |
| `initial` | INITIAL     |
| `finish`   | FINISH       |

> Observação: `initial` e `finish` podem aparecer várias vezes no arquivo, mas não podem estar aninhados.

---

## 3. Identificadores
- Devem começar com letra ou `_`.
- Podem conter letras, números e `_`.
- Qualquer identificador que não seja uma keyword será tokenizado como `IDENTIFIER`.

---

## 4. Números
- Suporta números decimais, hexadecimais (`0x`), binários (`0b`) e octais (`0o`).
- Números decimais podem conter ponto (`.`) para valores flutuantes.
- Implementado via `NumberReaderChain` com múltiplos `NumberReader`s específicos.

---

## 5. Strings
- Suporta aspas simples `'` e aspas duplas `"`.
- Escape sequences reconhecidas: `\'`, `\"`, `\\`, `\n`, `\t`.
- Quebras de linha não são permitidas dentro de strings (no momento).
- Implementado via `StringReaderChain`.

---

## 6. Comentários
- **Linha**: `// comentário até o final da linha`
- **Bloco**: `/* comentário de múltiplas linhas */`
- Comentários não são tokenizados, são ignorados.

---

## 7. Fluxo do Lexer
1. Ignora espaços em branco.
2. Ignora comentários.
3. Tenta identificar `Number` usando `NumberReaderChain`.
4. Tenta identificar `String` usando `StringReaderChain`.
5. Tenta identificar `Identifier` (incluindo keywords e `initial`/`finish`).
6. Tenta identificar `Symbol` ou `Compound Symbol`.
7. Caso nada seja reconhecido, lança `LexerException`.

---

## 8. Regras Especiais
- Todo arquivo deve iniciar com `INITIAL` e terminar com `FINISH`.
- `INITIAL`/`FINISH` podem aparecer mais de uma vez, mas **não podem ser aninhados**.
- Tokens `INITIAL` e `FINISH` são tratados como palavras-chave dentro do `IdentifierReader`.

---

## 9. Estrutura de ReaderChain
- `NumberReaderChain`, `StringReaderChain`, `IdentifierReader` são exemplos de *ReaderChain*.
- Cada `ReaderChain` implementa:
  - `valid(IStream $stream): bool` → verifica se consegue ler o token.
  - `read(IStream $stream): Token` → lê o token.
  - `tryRead(IStream $stream): ?Token` → tenta ler e retorna `null` se não conseguir.

---

## 10. Stream
- O lexer utiliza `IStream` (implementado atualmente como `SourceCharStream` ou via `SplFileObject`).
- Suporta leitura caracter a caracter sem carregar o arquivo completo na memória.
- Métodos principais:
  - `current()`: caractere atual
  - `peek($offset)`: próximo caractere
  - `advance()`: avança para o próximo caractere
  - `isAtEnd()`: verifica fim de stream
  - `getLine()`, `getColumn()`: posição atual

---

> Este documento deve ser atualizado sempre que novas regras de tokenização forem adicionadas ou modificadas.
