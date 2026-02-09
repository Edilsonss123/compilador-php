# Lexer – Estado Atual do Projeto

Este documento descreve **o que já foi implementado no Lexer**, bem como as **decisões de design** tomadas até o momento durante a construção.

---

## Visão Geral

O Lexer é responsável por transformar o código-fonte em uma sequência de **tokens**, que serão consumidos posteriormente pelo parser.

Características principais:

* Implementação manual (sem geradores como Lex/Flex)
* Leitura caractere a caractere
* Controle preciso de **linha** e **coluna** para mensagens de erro
* Uso de `Generator` para tokenização lazy

---

## Tokens Suportados

### Identificadores e Literais

* `IDENTIFIER` — nomes de variáveis e símbolos definidos pelo usuário
* `NUMBER` — números inteiros (base 10)
* `STRING` — strings delimitadas por aspas duplas (`"`)

### Palavras-chave (Keywords)

Reconhecidas diretamente no lexer:

* `if`, `else`, `while`, `for`, `return`
* `true`, `false`, `null`

> Decisão: keywords são resolvidas **no lexer**, não no parser, para simplificar a gramática.

---

### Operadores e Símbolos

#### Símbolos simples (1 caractere)

Mapeados via tabela, evitando `if/else` repetitivos:

* `+` `-` `*` `/`
* `=` `<` `>`
* `(` `)` `{` `}`
* `;` `,`

#### Símbolos compostos (2 caracteres)

Detectados por lookahead (`current + peek`):

* `==` `!=`
* `<=` `>=`
* `&&` `||`

> Decisão: **não mapear símbolos “na mão”** com `if`s, usar arrays associativos (`SYMBOLS` e `COMPOUND_SYMBOLS`).

---

## Comentários

### Comentário de linha

```text
// comentário
```

* Ignorado até a quebra de linha

### Comentário de bloco

```text
/* comentário */
```

* **Não suporta comentários aninhados** (decisão explícita)
* Gera erro se não for fechado

> Decisão: manter implementação simples e previsível, sem suporte a nesting.

---

## Strings

* Delimitadas por aspas duplas (`"`)
* **Não podem conter quebra de linha**
* Suporte a escapes:

  * `\"` → `"`
  * `\\` → `\`
  * `\n` → nova linha
  * `\t` → tab

Erros tratados:

* String não fechada
* Escape inválido
* Escape no final do arquivo

---

## Controle de Posição

O lexer mantém estado completo de localização:

* `line`
* `column`

Cada token carrega:

* tipo
* valor (quando aplicável)
* linha inicial
* coluna inicial

---

## Fluxo de Tokenização

* Método principal: `tokenize()`
* Retorna um `Generator<Token>`
* Sempre emite um token final:

```text
EOF
```

---

## Erros e Exceções

### `LexerException`

Usada para **erros léxicos reais**:

* Caractere inesperado
* String inválida
* Comentário de bloco não fechado

Contém:

* mensagem
* linha
* coluna

### `LexerInternalException`

Usada para **erros de programação**:

* Métodos chamados em estado inválido
* Situações que não deveriam ocorrer se o lexer for usado corretamente

> Decisão: separar erro do usuário (código inválido) de erro do desenvolvedor (bug no lexer).

---

## Decisões Importantes Tomadas

* Lexer **não depende de banco de dados** ou estado externo
* Uso de `peek()` para lookahead de símbolos compostos
* Keywords resolvidas no lexer
* Comentários de bloco **não aninhados**
* Strings não atravessam linhas
* Mapeamento de símbolos via tabelas, não via `if/else`
* Lexer falha rápido e com mensagens precisas

---

## Próximos Passos Possíveis
* Suporte a strings multilinha (opcional)
* Integração com Parser
* Testes automatizados para o lexer
* Modo de recovery para continuar após erros

---

📌 **Estado atual**: Lexer funcional, robusto, com comportamento previsível e pronto para ser consumido por um parser.
