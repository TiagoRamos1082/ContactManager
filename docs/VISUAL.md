# VISUAL.md — Interface e Comportamentos

Especificação visual, fluxos de tela e comportamentos esperados da interface CLI.

---

## 🎨 Estilo Visual

**Inspiração:** MS-DOS / ASCII Art  
**Formato:** Terminal 80x24 (padrão)  
**Cores:** ANSI com fallback para sem cores  
**Fonte:** Monoespacial (qualquer terminal)

---

## 🎭 Elementos Visuais

### Cores ANSI

| Cor | Código | Usado em | Exemplo |
|-----|--------|----------|---------|
| **Cyan** | `\033[36m` | Títulos e labels | `GERENCIADOR DE CONTATOS` |
| **Green** | `\033[32m` | Sucesso | `✓ Contato cadastrado...` |
| **Red** | `\033[31m` | Erro | `✗ Campo obrigatório` |
| **Yellow** | `\033[33m` | Info | `ℹ Deixe em branco para manter` |
| **Reset** | `\033[0m` | Volta ao normal | (automático) |

### Símbolos ASCII

| Símbolo | Significado | Exemplo |
|---------|-------------|---------|
| `=====` | Separador | `==========================` |
| `-----` | Linha de tabela | `--------------------------------------------------` |
| `✓` | Sucesso (green) | `✓ Contato cadastrado com sucesso.` |
| `✗` | Erro (red) | `✗ Este telefone ja esta cadastrado.` |
| `ℹ` | Info (yellow) | `ℹ Nenhum contato encontrado.` |
| `>` | Mensagem | `> Opcao invalida.` |
| `[  ]` | Input default | `Nome [João Silva]: ` |

---

## 🖥️ Telas e Fluxos

### Tela 1: Menu Principal

```
==========================
  GERENCIADOR DE CONTATOS
==========================

1 - Cadastrar contato
2 - Listar contatos
3 - Buscar contato
4 - Editar contato
5 - Excluir contato
0 - Sair

Opcao: _
```

**Comportamento:**
- Aparece ao iniciar e após cada ação
- Aguarda entrada de número 0-5
- Entrada inválida → erro → volta ao menu
- Entra e sai pela opção selecionada

---

### Tela 2: Cadastrar Contato

```
==========================
  CADASTRAR CONTATO
==========================

Nome: _
```

Depois de preencher nome:
```
Telefone: _
```

Se sucesso:
```
✓ Contato cadastrado com sucesso.

Pressione ENTER para continuar...
```

Se erro (campo vazio):
```
✗ Nome nao pode estar vazio.

Pressione ENTER para continuar...
```

Se erro (telefone duplicado):
```
✗ Este telefone ja esta cadastrado.

Pressione ENTER para continuar...
```

**Fluxo:**
1. Exibe header
2. Pede nome (obrigatório)
3. Pede telefone (obrigatório)
4. Valida e salva
5. Exibe resultado
6. Aguarda ENTER
7. Volta ao menu

---

### Tela 3: Listar Contatos

**Sem contatos:**
```
==========================
  LISTA DE CONTATOS
==========================

ℹ Nenhum contato encontrado.

Pressione ENTER para continuar...
```

**Com contatos:**
```
==========================
  LISTA DE CONTATOS
==========================

ID   NOME                      TELEFONE
--------------------------------------------------
1    João Silva                11987654321
2    Maria Santos              21999887766
3    Ana Costa                 31998765432

Pressione ENTER para continuar...
```

**Formatação:**
- Coluna ID: 4 caracteres esquerda
- Coluna NOME: 25 caracteres esquerda (trunca se maior)
- Coluna TELEFONE: 20 caracteres esquerda (trunca se maior)
- Tabela tem cabeçalho + linha separadora

---

### Tela 4: Buscar Contato

```
==========================
  BUSCAR CONTATO
==========================

Nome (parcial): silva
```

Se encontrado:
```
==========================
  BUSCAR CONTATO
==========================

Nome (parcial): silva

ID   NOME                      TELEFONE
--------------------------------------------------
1    João Silva                11987654321

Pressione ENTER para continuar...
```

Se não encontrado:
```
==========================
  BUSCAR CONTATO
==========================

Nome (parcial): xyz

ℹ Nenhum contato encontrado.

Pressione ENTER para continuar...
```

**Comportamento:**
- Busca case-insensitive (SILVA = silva = Silva)
- Busca parcial (silva encontra "João Silva")
- Se vazio → lista vazia (não erro)

---

### Tela 5: Editar Contato

**Passo 1: Exibir lista e pedir ID**
```
==========================
  EDITAR CONTATO
==========================

ID   NOME                      TELEFONE
--------------------------------------------------
1    João Silva                11987654321
2    Maria Santos              21999887766

ID do contato: _
```

**Passo 2: Exibir dados atuais com defaults**
```
==========================
  EDITAR CONTATO
==========================

ID do contato: 1

ℹ Deixe em branco para manter o valor atual.

ID: 1
Nome: João Silva
Telefone: 11987654321

Novo nome [João Silva]: _
```

Usuário deixa em branco (pressiona ENTER):
```
Novo telefone [11987654321]: _
```

**Passo 3: Se sucesso**
```
✓ Contato atualizado com sucesso.

Pressione ENTER para continuar...
```

**Passo 3: Se erro**
```
✗ Este telefone ja esta cadastrado em outro contato.

Pressione ENTER para continuar...
```

**Comportamento de campos vazios:**
```
Novo nome [João Silva]: 
(deixa vazio = mantém "João Silva")

Novo telefone [11987654321]: 11988888888
(preenchido = atualiza para "11988888888")

Resultado:
✓ Contato atualizado com sucesso.
Nome: João Silva (manteve)
Telefone: 11988888888 (atualizou)
```

---

### Tela 6: Excluir Contato

**Passo 1: Exibir lista e pedir ID**
```
==========================
  EXCLUIR CONTATO
==========================

ID   NOME                      TELEFONE
--------------------------------------------------
1    João Silva                11987654321
2    Maria Santos              21999887766

ID do contato: _
```

**Passo 2: Exibir dados e pedir confirmação**
```
==========================
  EXCLUIR CONTATO
==========================

ID do contato: 1

ID: 1
Nome: João Silva
Telefone: 11987654321

✗ ATENCAO: Esta acao nao pode ser desfeita!
Deseja realmente excluir? (s/n) [n]: _
```

**Passo 3A: Confirmado (s)**
```
✓ Contato excluido com sucesso.

Pressione ENTER para continuar...
```

**Passo 3B: Cancelado (n ou deixa vazio)**
```
ℹ Exclusao cancelada.

Pressione ENTER para continuar...
```

**Comportamento:**
- Default é "n" (cancelar)
- Apenas "s" exclui
- Qualquer outra entrada = cancelar

---

### Tela 7: Sair

```
==========================
  ATE LOGO!
==========================

(encerra aplicação)
```

---

## 🔄 Fluxo Completo — Exemplo

```
[INICIAR]
    ↓
[CLEAR TERMINAL]
    ↓
[EXIBIR MENU PRINCIPAL]
    ↓
Usuário escolhe: 1 (Cadastrar)
    ↓
[CLEAR]
[EXIBIR "CADASTRAR CONTATO"]
    Pede: Nome
    Entrada: "João Silva"
    Pede: Telefone
    Entrada: "11987654321"
    ↓
    [VALIDAR]
    ✓ Campos preenchidos
    ✓ Telefone único
    ↓
    [SALVAR]
    ↓
[EXIBIR] ✓ Contato cadastrado com sucesso.
[AGUARDAR] ENTER
    ↓
[CLEAR]
[VOLTAR AO MENU PRINCIPAL]
    ↓
Usuário escolhe: 2 (Listar)
    ↓
[CLEAR]
[EXIBIR "LISTA DE CONTATOS"]
    ID   NOME           TELEFONE
    1    João Silva     11987654321
    ↓
[AGUARDAR] ENTER
    ↓
[CLEAR]
[VOLTAR AO MENU PRINCIPAL]
    ↓
Usuário escolhe: 0 (Sair)
    ↓
[CLEAR]
[EXIBIR] "ATE LOGO!"
[FIM]
```

---

## 🎯 Comportamentos Esperados

### Clear Terminal
- **Windows:** Comando `cls`
- **Linux/Mac:** Comando `clear`
- Executa automaticamente quando entra/sai de tela
- Resultado: Terminal limpo, foco na tarefa atual

### Prompts com Default
```
Nome [João Silva]: 
(pressiona ENTER = mantém "João Silva")

Nome [João Silva]: Maria
(digita = substitui por "Maria")
```

### Validação em Tempo Real
```
Nome: 
(deixa vazio, tenta ENTER)
✗ Campo obrigatório.
Nome: 
(repete até preenchido)
```

### Mensagens Coloridas
```
✓ Sucesso (verde)
✗ Erro (vermelho)
ℹ Info (amarelo)
(normal em branco/padrão)
```

### Tabela Formatada
```
Sem contatos: ℹ Nenhum contato encontrado.

Com contatos:
ID   NOME                      TELEFONE
--------------------------------------------------
1    João Silva                11987654321

Coluna NOME: trunca em 25 chars
Coluna TELEFONE: trunca em 20 chars
```

---

## 📐 Dimensões de Tela

**Terminal padrão:** 80 caracteres × 24 linhas

**Layouts:**
```
=========================  (26 chars wide)
  TITULO
=========================

Conteúdo              (máx 78 chars para margin)

Pressione ENTER para continuar...
```

**Tabela:**
```
  ID   NOME                      TELEFONE
  ---- --------- (25 chars) --------- (20 chars)
  1    João Silva                11987654321
```

---

## 🎨 Paleta de Cores

| Elemento | Cor | Quando |
|----------|-----|--------|
| Título header | Cyan | Sempre |
| Rótulo prompt | Branco | Sempre |
| ✓ Sucesso | Verde | Operação OK |
| ✗ Erro | Vermelho | Validação falhou |
| ℹ Info | Amarelo | Dica/aviso |
| Dados normais | Branco | Tabelas, listas |

**Fallback:** Se terminal não suporta cores, exibe sem cor (mesmo símbolo)

---

## ⌨️ Entrada de Usuário

### Tipos de Input

| Tipo | Comportamento | Exemplo |
|------|---------------|---------|
| **Obrigatório** | Repete até preenchido | `promptRequired()` |
| **Com default** | ENTER = default | `prompt('Nome', 'João')` |
| **Sem default** | ENTER = string vazia | `prompt('Nome')` |
| **Opção menu** | Apenas 0-5 | `promptOption()` |

### Validação
- Whitespace trim automaticamente (início/fim)
- Vazio → validação depende do tipo
- Caracteres especiais → permitidos (sem escape)

---

## 🚨 Mensagens de Erro (padrão)

| Situação | Mensagem | Cores |
|----------|----------|-------|
| Campo vazio | `Nome nao pode estar vazio.` | ✗ vermelho |
| Telefone duplicado | `Este telefone ja esta cadastrado.` | ✗ vermelho |
| ID não encontrado | `Contato nao encontrado.` | ✗ vermelho |
| Opção inválida | `Opcao invalida.` | ✗ vermelho |
| Busca vazia | `Nenhum contato encontrado.` | ℹ amarelo |
| Edição cancelada | `Exclusao cancelada.` | ℹ amarelo |
| Sucesso | `Contato cadastrado com sucesso.` | ✓ verde |

---

## 🎓 Regras de UI

1. **Sempre clear antes de nova tela** ✓
2. **Menu sempre volta após ação** ✓
3. **Validação bloqueia ação** ✓
4. **Confirmação antes de destruir** ✓
5. **Default sensato em campos** ✓
6. **Mensagem explícita de sucesso/erro** ✓
7. **Sem surpresas** ✓
8. **Input obrigatório repete** ✓

---

## 🔍 Verificação Visual

Para verificar implementação:

```bash
php index.php

# Teste cada fluxo:
# 1. Menu appears clean
# 2. Cores appear (ou sem cores, sem erro)
# 3. Clear funciona entre telas
# 4. Tabela formatada corretamente
# 5. Defaults aparecem em edição
# 6. Confirmação funciona
# 7. Mensagens aparecem coloridas
# 8. Símbolos aparecem corretamente
```

---

## 📸 Screenshots Esperados

(ASCII representation)

```
╔════════════════════════════╗
║ GERENCIADOR DE CONTATOS    ║
║                            ║
║ 1 - Cadastrar contato      ║
║ 2 - Listar contatos        ║
║ 3 - Buscar contato         ║
║ 4 - Editar contato         ║
║ 5 - Excluir contato        ║
║ 0 - Sair                   ║
║                            ║
║ Opcao: 1                   ║
└────────────────────────────┘
```

(Depois de ENTER, limpa e entra em cadastro)

```
╔════════════════════════════╗
║ CADASTRAR CONTATO          ║
║                            ║
║ Nome: João Silva           ║
║ Telefone: 11987654321      ║
║                            ║
║ ✓ Contato cadastrado...    ║
║ Pressione ENTER...         ║
└────────────────────────────┘
```

---

**Documento espelhado com interface. Revisar visual com cada mudança de UI.**
