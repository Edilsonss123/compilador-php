# 📘 README — Análise Semântica da DSL

## Visão Geral

Este documento descreve a **fase de Análise Semântica** do compilador da DSL.  
Essa fase ocorre **após o parsing sintático**, quando o código já possui uma **AST válida**, e tem como objetivo validar **o significado do programa**, não sua forma.

> **Parser valida estrutura.  
> Análise semântica valida sentido.**

---

## 🧭 Posição no Pipeline do Compilador

Pipeline completo:

1. **Lexer** → gera tokens  
2. **Parser Sintático** → gera AST  
3. **Análise Semântica** ← 📍 *este estágio*  
4. Interpretador / Codegen (futuro)

A análise semântica **nunca lê tokens** e **nunca altera a AST**.  
Ela apenas **percorre** a árvore e valida regras da linguagem.

---

## 🎯 Objetivos da Análise Semântica

- Garantir que o programa **obedeça às regras da DSL**
- Detectar erros que **não podem ser expressos pela gramática**
- Produzir erros claros **antes da execução**
- Preparar a AST para execução ou geração de código

---

## 🚫 O que NÃO é responsabilidade da Semântica

A análise semântica **NÃO** deve:

- Reinterpretar sintaxe
- Validar precedência ou estrutura
- Executar código
- Avaliar expressões
- Gerar código
- Corrigir AST

Tudo isso pertence a outras fases.

---

## ✅ O que a Análise Semântica valida

### 1️⃣ Estrutura Global do Programa

- Deve existir **exatamente um** bloco `initial`
- Deve existir **exatamente um** bloco `finish`
- `finish` deve aparecer **após** `initial`
- Nenhum statement pode existir fora do escopo permitido

---

### 2️⃣ Escopos

- Cada bloco `{}` cria um novo escopo
- Funções criam escopo próprio
- Variáveis respeitam o escopo onde foram declaradas
- Escopos internos podem sombrear externos (se permitido)

---

### 3️⃣ Variáveis

- Variável não pode ser usada antes de ser atribuída
- Variável não pode ser redeclarada no mesmo escopo
- Uso de identificadores inexistentes gera erro semântico

---

### 4️⃣ Controle de Fluxo

- `return` só é permitido dentro de função
- `return` fora de função gera erro
- (futuro) `break` / `continue` só dentro de loops

---

### 5️⃣ Funções e Classes

- Funções não podem ter nomes duplicados no mesmo escopo
- Classes não podem ter nomes duplicados
- Parâmetros de função não podem ser duplicados
- Chamadas de função devem respeitar aridade (se aplicável)

---

### 6️⃣ Chamadas e Built-ins

- Chamadas devem apontar para funções existentes
- Comandos especiais (ex: `echo`) são validados semanticamente
- Identificadores reservados não podem ser usados como variáveis

---

## 🧱 Arquitetura da Fase Semântica

### Componentes principais

```
SemanticAnalyzer
 ├── AstVisitor
 ├── ScopeStack
 ├── SymbolTable
 ├── SemanticError / SemanticException
```

---

## 📦 SemanticAnalyzer

Responsável por:
- Iniciar a análise
- Percorrer a AST
- Orquestrar escopos
- Disparar erros semânticos

Exemplo de uso:

```php
$program = $parser->parse();

$analyzer = new SemanticAnalyzer();
$analyzer->analyze($program);
```

---

## 🌳 AstVisitor

Implementa o padrão **Visitor**, permitindo:

- Percorrer a AST sem acoplamento
- Separar regras por tipo de nó
- Reutilização futura (execução, debug, otimização)

Cada nó da AST possui um método `accept(visitor)`.

---

## 🧠 ScopeStack

- Gerencia entrada e saída de escopos
- Mantém visibilidade de símbolos
- Implementa shadowing (se permitido)

---

## 📚 SymbolTable

- Armazena símbolos:
  - variáveis
  - funções
  - classes
- Associa nomes a declarações
- Detecta duplicidade e uso inválido

---

## ❌ SemanticException

Erro lançado quando uma regra semântica é violada.

Deve conter:
- mensagem clara
- nó da AST relacionado (se possível)
- contexto do erro

Exemplo:

```
Erro semântico: variável '_c1' usada antes de atribuição
```

---

## 🧪 Estratégia de Implementação Recomendada

Implementar a análise semântica **incrementalmente**:

1. Validação de `initial / finish`
2. Controle básico de escopos
3. Uso correto de variáveis
4. `return` fora de função
5. Chamadas inválidas

---

## 🧠 Princípios de Design

- AST é **imutável**
- Semântica não altera estrutura
- Visitor não executa código
- Erros devem ser detectados **o mais cedo possível**
- Clareza > otimização

---

## 🏁 Conclusão

A Análise Semântica é a ponte entre:

> **“o código está bem formado”**  
> **e**  
> **“o código faz sentido”**

Com essa fase bem definida, o compilador fica:
- mais confiável
- mais previsível
- pronto para execução ou geração de código
