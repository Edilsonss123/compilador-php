# Parsing Sintático da DSL

## Gramática (BNF simplificada)

```text
program            ::= initial_marker statement* finish_marker EOF

initial_marker     ::= INITIAL
finish_marker      ::= FINISH

statement          ::= block
                     | if_statement
                     | while_statement
                     | for_statement
                     | return_statement
                     | function_declaration
                     | class_declaration
                     | echo_statement
                     | expression_statement

block              ::= LBRACE statement* RBRACE

if_statement       ::= IF LPAREN expression RPAREN statement (ELSE statement)?
while_statement    ::= WHILE LPAREN expression RPAREN statement
for_statement      ::= FOR LPAREN expression? SEMICOLON expression? SEMICOLON expression? RPAREN statement
return_statement   ::= RETURN expression? SEMICOLON
echo_statement     ::= ECHO expression SEMICOLON

function_declaration ::= FUNCTION IDENTIFIER LPAREN parameters? RPAREN block
class_declaration    ::= CLASS IDENTIFIER block
parameters           ::= IDENTIFIER (COMMA IDENTIFIER)*

expression_statement ::= expression SEMICOLON
expression           ::= assignment
assignment           ::= IDENTIFIER ASSIGN assignment | logic_or
logic_or             ::= logic_and (OR logic_and)*
logic_and            ::= equality (AND equality)*
equality             ::= comparison ((EQUALS | NOT_EQUALS) comparison)*
comparison           ::= term ((GREATER | GREATER_EQUALS | LESS | LESS_EQUALS) term)*
term                 ::= factor ((PLUS | MINUS) factor)*
factor               ::= unary ((STAR | SLASH | MOD) unary)*
unary                ::= (NOT | MINUS) unary | call
call                 ::= primary (LPAREN arguments? RPAREN)*
arguments            ::= expression (COMMA expression)*
primary              ::= NUMBER
                     | STRING
                     | IDENTIFIER
                     | TRUE
                     | FALSE
                     | NULL
                     | LPAREN expression RPAREN
```

## Cadeia de Parsers

- `Parser`: fachada; delega para `ProgramParser`.
- `ProgramParser`: parser raiz.
- `StatementParser`: escolhe uma regra de statement com base no token atual.
- `BlockParser`: parse exclusivo de blocos `{ ... }`.
- `ExpressionParser`: parse exclusivo de expressões.

## Contratos de Consumo

- `ProgramParser`
  - Consome `INITIAL`, depois `statement*`, depois `FINISH`, depois `EOF`.
  - Não chama parse de expressão diretamente.
- `StatementParser`
  - Decide por token atual.
  - Sempre retorna exatamente 1 statement quando bem-sucedido.
  - Deve avançar o cursor ao retornar statement.
- `ExpressionParser`
  - Nunca consome `SEMICOLON`.
  - Nunca consome `LBRACE`/`RBRACE`.
  - Para no fim da expressão.
- `BlockParser`
  - Consome `LBRACE`.
  - Faz loop usando `StatementParser`.
  - Consome `RBRACE`.

## Regras Estruturais

- `INITIAL` e `FINISH` são marcadores de fronteira do programa.
- `INITIAL`/`FINISH` não são tratados como statements comuns dentro do corpo.
- Sequências inválidas devem falhar no parser.
  - Exemplo: `finish e initial` falha no início do programa.

## Erros Sintáticos

O parser deve falhar imediatamente na primeira inconsistência, com:

- token inesperado
- fim de arquivo inesperado
- fechamento de bloco ausente
- linha e coluna do token atual (quando houver token)

As mensagens devem ser emitidas como `ParseException` com contexto sintático.
