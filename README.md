# ContactManager — CRUD de Contatos em PHP

Um gerenciador de contatos simples executado no terminal, desenvolvido em PHP puro com arquitetura MVC.

---

## 📋 Requisitos Funcionais

✓ Criar um contato  
✓ Editar um contato  
✓ Excluir um contato  
✓ Visualizar lista de contatos  
✓ Buscar contato por nome  

---

## 🎯 Regras de Negócio

- Um contato não pode possuir campos vazios (nome e telefone são obrigatórios)
- Um telefone não pode estar associado a mais de um contato
- Contatos podem possuir nomes repetidos
- Validação de unicidade de telefone considera todos os contatos já cadastrados
- Na edição, campos vazios mantêm o valor anterior

---

## 🏗️ Arquitetura

Padrão MVC simples com separação de responsabilidades:

```
src/
├── Model/
│   └── Contact.php              # Entidade Contato (nome, telefone, getters/setters)
├── Repository/
│   └── ContactRepository.php    # Acesso a dados (leitura/escrita JSON)
├── Controller/
│   └── ContactController.php    # Lógica de negócio (validações, orquestra operações)
└── View/
    └── MenuView.php             # Interface CLI (exibição e entrada de dados)

data/
└── contacts.json                # Persistência em JSON

index.php                         # Ponto de entrada e loop principal
```

---

## 🔧 Componentes

### Model → `Contact.php`
Entidade pura com propriedades e métodos de acesso:
- `id` (int) — identificador único incremental
- `name` (string) — nome do contato
- `phone` (string) — telefone do contato
- Getters e setters para cada propriedade
- `toArray()` / `fromArray()` — serialização

### Repository → `ContactRepository.php`
Camada de persistência (acesso ao arquivo JSON):
- `findAll()` — retorna todos os contatos
- `findById(id)` — busca por ID
- `findByName(term)` — busca parcial por nome (case-insensitive)
- `phoneExists(phone, excludeId?)` — valida unicidade de telefone
- `save(contact)` — insere novo contato
- `update(contact)` — atualiza contato existente
- `delete(id)` — remove contato
- `nextId()` — gera próximo ID disponível

### Controller → `ContactController.php`
Orquestra operações e aplica regras de negócio:
- `create(name, phone)` → valida, verifica unicidade, persiste
- `listAll()` → retorna todos
- `search(term)` → busca por termo
- `edit(id, name?, phone?)` → permite campos vazios (mantém anterior)
- `delete(id)` → remove contato

### View → `MenuView.php`
Interface CLI com suporte a cores ANSI:
- `header()` — exibe título com linha
- `success()` / `error()` / `info()` — mensagens formatadas (✓/✗/ℹ)
- `mainMenu()` — menu principal
- `contactTable()` — lista formatada de contatos
- `showContact()` — exibe dados de um contato
- `prompt(label, default?)` — entrada de texto com valor padrão
- `promptRequired(label)` — entrada obrigatória
- `promptOption()` — entrada de opção do menu
- `pressEnter()` — aguarda confirmação
- `clear()` — limpa terminal (Windows/Unix)

### Entry Point → `index.php`
Loop principal que:
1. Exibe menu
2. Captura opção do usuário
3. Chama fluxo correspondente
4. Integra Controller + View

---

## 📊 Fluxos de Uso

### 1. Cadastrar Contato
```
Menu → Opção 1 → Preencher nome → Preencher telefone
→ Validar campos (obrigatórios)
→ Validar unicidade de telefone
→ Salvar em contacts.json
→ Exibir confirmação
```

### 2. Listar Contatos
```
Menu → Opção 2 → Exibir tabela formatada
(ID | NOME | TELEFONE)
```

### 3. Buscar Contato
```
Menu → Opção 3 → Digitar termo → Busca parcial no nome (case-insensitive)
→ Exibir resultados
```

### 4. Editar Contato
```
Menu → Opção 4 → Exibir lista → Escolher ID
→ Exibir dados atuais com valores como padrão
→ Digitar novo nome (branco = mantém) 
→ Digitar novo telefone (branco = mantém)
→ Validar campos preenchidos (não vazios)
→ Validar unicidade de telefone
→ Atualizar e salvar
```

### 5. Excluir Contato
```
Menu → Opção 5 → Exibir lista → Escolher ID
→ Exibir dados do contato
→ Solicitar confirmação (s/n)
→ Remover se confirmado
→ Exibir confirmação
```

---

## 💾 Persistência

**Formato:** JSON  
**Localização:** `data/contacts.json`  
**Por quê:**
- Zero dependências externas (JSON nativo em PHP)
- Legível e editável manualmente
- Suficiente para volume esperado
- Não requer configuração de banco de dados

**Exemplo:**
```json
[
  {
    "id": 1,
    "name": "João Silva",
    "phone": "11987654321"
  },
  {
    "id": 2,
    "name": "Maria Santos",
    "phone": "21999887766"
  }
]
```

---

## 🚀 Como Usar

### Pré-requisitos
- PHP 7.4+ instalado no sistema
- Acesso ao terminal/CMD

### Instalação
1. Clone ou copie o projeto
2. Navegue até a pasta:
   ```bash
   cd ContactManager
   ```

### Executar
```bash
php index.php
```

A interface aparecerá no terminal com cores (se suportado).

### Parar
- Escolha opção `0` no menu ou `Ctrl+C`

---

## 🎨 Melhorias de UX/UI

✓ **Cores ANSI** — Suporte a cores com fallback para modo sem cores  
✓ **Mensagens formatadas** — Sucesso (✓ verde), erro (✗ vermelho), info (ℹ amarelo)  
✓ **Defaults nos prompts** — Valores atuais aparecem como padrão  
✓ **Edição parcial** — Campos vazios preservam valores anteriores  
✓ **Confirmação de exclusão** — Protege contra exclusão acidental  
✓ **Suporte cross-platform** — `cls` (Windows) ou `clear` (Unix/Linux)  
✓ **Tabela formatada** — Coluna de ID, nome e telefone alinhados  

---

## 📝 Decisões Técnicas

| Decisão | Justificativa |
|---------|---------------|
| IDs incrementais | Identificar contatos sem depender de índices do array |
| Busca parcial (stripos) | Simples, sem regex, case-insensitive |
| Validação exata de telefone | Evita duplicação sem máscara |
| `while(true)` no loop | Simples e direto para interface CLI |
| Sem autoload (require_once) | Sem Composer, conforme orientação |
| JSON em vez de CSV/BD | Sem dependências, legível, suficiente |

---

## 🔄 Fluxo de Dados

```
index.php (orquestradora)
    ↓
MenuView (captura entrada do usuário)
    ↓
ContactController (aplica regras de negócio)
    ↓
ContactRepository (acessa arquivo JSON)
    ↓
Contact (entidade serializada)
    ↓
(persistência em data/contacts.json)
    ↓
MenuView (exibe resultado)
```

---

## 📚 Exemplo de Uso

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

Opcao: 1

==========================
  CADASTRAR CONTATO
==========================

Nome: João Silva
Telefone: 11987654321

✓ Contato cadastrado com sucesso.

Pressione ENTER para continuar...
```

---

## 🛠️ Manutenção e Extensibilidade

### Para adicionar um novo campo no Contato:
1. Adicione propriedade em `Contact.php`
2. Adicione getter/setter
3. Atualize `toArray()` e `fromArray()`
4. Ajuste campos no `ContactTable` (MenuView.php)
5. Atualize fluxos de criação/edição (index.php)

### Para adicionar uma nova operação:
1. Implemente método no `ContactController`
2. Adicione opção no menu (MenuView.mainMenu)
3. Implemente fluxo em index.php
4. Teste validações e persistência

---

## 📄 Licença

Projeto educacional — Uso livre.

---

Desenvolvido com ❤️ em PHP puro.
