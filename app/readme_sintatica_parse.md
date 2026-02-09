echo "# Compilador - Análise Sintática (Parsing)

## Objetivo
Transformar a sequência de tokens fornecida pelo lexer em uma **árvore de sintaxe abstrata (AST)**, representando a estrutura hierárquica do programa.

---

## Componentes Principais

### 1. Parser
- Recebe tokens do **Lexer**
- Valida a ordem e a estrutura sintática
- Constrói **nós da AST** de acordo com a gramática da linguagem
- Detecta erros de sintaxe e pode utilizar **modo de recovery** para continuar a análise

### 2. Gramática
Exemplos de regras que podem ser implementadas:

#### Expressões
\`\`\`text
expression ::= term ((PLUS | MINUS) term)*
term       ::= factor ((STAR | SLASH) factor)*
factor     ::= NUMBER | IDENTIFIER | LPAREN expression RPAREN
\`\`\`

#### Atribuições
\`\`\`text
assignment ::= IDENTIFIER ASSIGN expression SEMICOLON
\`\`\`

#### Blocos
\`\`\`text
block ::= LBRACE statement* RBRACE
\`\`\`

#### Condicionais
\`\`\`text
if_statement ::= IF LPAREN expression RPAREN block (ELSE block)?
\`\`\`

#### Loops
\`\`\`text
while_statement ::= WHILE LPAREN expression RPAREN block
for_statement   ::= FOR LPAREN assignment expression SEMICOLON expression RPAREN block
\`\`\`

---

## Estrutura da AST
Cada nó da AST representa um elemento sintático:

- **ProgramNode** → nó raiz, contém todos os statements  
- **AssignmentNode** → representa \`IDENTIFIER = expression;\`  
- **BinaryOpNode** → representa operações binárias (\`+\`, \`-\`, \`*\`, \`/\`)  
- **NumberNode** → representa literais numéricos  
- **IdentifierNode** → representa variáveis  
- **BlockNode** → bloco de statements  
- **IfNode** → estrutura condicional  
- **WhileNode / ForNode** → loops  

---

## Modo de Recovery
Permite que o parser continue mesmo após encontrar erros:

- Detectar erro em token inesperado
- Ignorar tokens até encontrar ponto de sincronização (como \`;\`, \`}\` ou keywords)
- Continuar parsing a partir do ponto de sincronização

> Importante para gerar mensagens de erro múltiplas sem interromper a compilação.

---

## Exceções e Erros
- **UnexpectedTokenException** → token inesperado na posição atual  
- **MissingTokenException** → token esperado não encontrado  
- **ParserRecoveryException** → erro detectado, parser entra em modo de recovery  

---

## Fluxo do Parsing
1. Receber tokens do lexer  
2. Analisar cada token segundo as regras da gramática  
3. Criar nós da AST correspondentes  
4. Validar consistência estrutural  

**Em caso de erro:**
- Acionar o modo de recovery  
- Registrar erro  
- Continuar parsing  

5. Ao final, retornar a AST completa para etapas posteriores (ex.: interpretação ou geração de código)"

---

## Próximos Passos Possíveis
* Testes automatizados para o parse
* Análise Semântica
* Geração de Código Intermediário
* Otimização
* Geração de Código de Máquina


---

