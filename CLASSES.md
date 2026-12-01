# CLASSES.md — Arquitetura e Componentes

Documentação técnica de todas as classes, responsabilidades e padrões arquiteturais.

---

## 🏗️ Visão Geral da Arquitetura

```
┌─────────────────────────────────────────────────────────┐
│                    index.php (Entry)                     │
│            ↓ Orquestra instâncias e loop                 │
├─────────────────────────────────────────────────────────┤
│                                                           │
│    ┌──────────────┬──────────────┬──────────────┐       │
│    │              │              │              │       │
│    ↓              ↓              ↓              ↓       │
│  View        Controller     Repository       Model      │
│  MenuView    ContactCtrl    ContactRepo     Contact     │
│  (UI/CLI)    (Business)     (Persist)       (Entity)    │
│    │              │              │              │       │
│    └──────────────┴──────────────┴──────────────┘       │
│                       ↓                                   │
│              data/contacts.json (Storage)               │
└─────────────────────────────────────────────────────────┘
```

**Padrão:** MVC + Repository

---

## 📦 Componentes Detalhados

### 1. Model → `src/Model/Contact.php`

**Responsabilidade:** Entidade pura, representa um contato

**Propriedades:**
```php
private int $id;        // Identificador único incremental
private string $name;   // Nome do contato (pode repetir)
private string $phone;  // Telefone do contato (único)
```

**Métodos:**

| Método | Entrada | Saída | Descrição |
|--------|---------|-------|-----------|
| `__construct()` | id, name, phone | void | Cria nova instância |
| `getId()` | - | int | Retorna ID |
| `getName()` | - | string | Retorna nome |
| `setName()` | string $name | void | Define novo nome |
| `getPhone()` | - | string | Retorna telefone |
| `setPhone()` | string $phone | void | Define novo telefone |
| `toArray()` | - | array | Serializa para array |
| `fromArray()` | array $data | Contact | Factory: cria de array |

**Exemplo de uso:**
```php
$contact = new Contact(1, 'João Silva', '11987654321');
echo $contact->getName(); // "João Silva"

$contact->setPhone('11988888888');
$array = $contact->toArray(); // ['id' => 1, 'name' => '...', 'phone' => '...']

$novoContact = Contact::fromArray($array);
```

**Padrão:** Entity com getter/setter + serialização

---

### 2. Repository → `src/Repository/ContactRepository.php`

**Responsabilidade:** Acesso a dados, persistência em JSON

**Dependências:**
- `Contact` — importado via require_once
- `data/contacts.json` — arquivo de persistência

**Métodos CRUD:**

| Método | Entrada | Saída | Descrição |
|--------|---------|-------|-----------|
| `__construct()` | string $filePath | void | Inicializa e cria arquivo se não existe |
| `findAll()` | - | Contact[] | Retorna todos os contatos |
| `findById()` | int $id | Contact\|null | Busca por ID exato |
| `findByName()` | string $term | Contact[] | Busca parcial por nome (case-insensitive) |
| `phoneExists()` | string $phone, ?int $excludeId | bool | Verifica unicidade (ignora ID se passado) |
| `save()` | Contact $contact | void | Insere novo contato |
| `update()` | Contact $updated | bool | Atualiza contato existente |
| `delete()` | int $id | bool | Remove contato |
| `nextId()` | - | int | Gera próximo ID disponível |

**Fluxo Interno:**
```php
findAll()           // Lê arquivo JSON
    ↓
json_decode()       // Converte para array
    ↓
Contact::fromArray() // Cria objetos Contact
    ↓
Retorna array de Contact

...depois...

persist()           // Converte para array
    ↓
json_encode()       // Serializa
    ↓
file_put_contents() // Escreve no arquivo
```

**Exemplo de uso:**
```php
$repo = new ContactRepository('data/contacts.json');

// Salvar novo
$contact = new Contact($repo->nextId(), 'João', '11987654321');
$repo->save($contact);

// Buscar
$found = $repo->findById(1);
$byName = $repo->findByName('João');

// Atualizar
$found->setName('João Silva');
$repo->update($found);

// Deletar
$repo->delete(1);

// Verificar duplicação
if (!$repo->phoneExists($phone)) {
    $repo->save($newContact);
}
```

**Padrão:** Data Access Object (DAO)

---

### 3. Controller → `src/Controller/ContactController.php`

**Responsabilidade:** Lógica de negócio, orquestra Model + Repository

**Dependências:**
- `ContactRepository` — acesso aos dados

**Métodos:**

| Método | Entrada | Saída | Descrição |
|--------|---------|-------|-----------|
| `__construct()` | ContactRepository | void | Injeta dependência |
| `create()` | name, phone | array{success, message} | Valida, verifica unicidade, salva |
| `listAll()` | - | Contact[] | Retorna todos |
| `search()` | term | Contact[] | Busca por termo |
| `edit()` | id, name?, phone? | array{success, message} | Edição parcial com validação |
| `delete()` | id | array{success, message} | Deleta e valida |

**Validações (create/edit):**
```php
1. trim() — remove whitespace
2. Verifica campo vazio → retorna erro se vazio
3. Verifica unicidade de telefone → erro se duplicado
4. Atualiza/salva → retorna sucesso
```

**Exemplo de uso:**
```php
$controller = new ContactController($repository);

// Criar
$result = $controller->create('João Silva', '11987654321');
if ($result['success']) {
    echo $result['message']; // "Contato cadastrado com sucesso."
}

// Listar
$todos = $controller->listAll();

// Buscar
$resultados = $controller->search('Silva');

// Editar
$result = $controller->edit(1, 'João Novo', null); // nome muda, telefone mantém

// Deletar
$result = $controller->delete(1);
```

**Padrão:** Service/Business Logic Layer

---

### 4. View → `src/View/MenuView.php`

**Responsabilidade:** Interface CLI, entrada/saída terminal

**Suporte:**
- Cores ANSI (com fallback para sem cores)
- Cross-platform (Windows/Linux)
- Clear terminal automaticamente

**Métodos Output:**

| Método | Entrada | Descrição |
|--------|---------|-----------|
| `header()` | title | Exibe título com borda (cyan) |
| `line()` | - | Desenha linha separadora |
| `success()` | text | Mensagem com ✓ verde |
| `error()` | text | Mensagem com ✗ vermelho |
| `info()` | text | Mensagem com ℹ amarelo |
| `message()` | text | Mensagem simples |
| `mainMenu()` | - | Exibe menu principal |
| `contactTable()` | Contact[] | Exibe lista formatada em tabela |
| `showContact()` | Contact | Exibe dados de um contato |
| `clear()` | - | Limpa terminal (cls/clear) |

**Métodos Input:**

| Método | Entrada | Retorna | Descrição |
|--------|---------|---------|-----------|
| `prompt()` | label, default? | string | Entrada com valor padrão |
| `promptRequired()` | label | string | Entrada obrigatória (repete até preenchida) |
| `promptOption()` | - | string | Entrada de opção do menu |
| `pressEnter()` | - | void | Aguarda ENTER |

**Cores ANSI:**
```php
private const COLOR_RESET  = "\033[0m";     // Reset
private const COLOR_GREEN  = "\033[32m";    // ✓ Sucesso
private const COLOR_RED    = "\033[31m";    // ✗ Erro
private const COLOR_YELLOW = "\033[33m";    // ℹ Info
private const COLOR_CYAN   = "\033[36m";    // Título
```

**Exemplo de uso:**
```php
$view = new MenuView();

$view->header('CADASTRAR CONTATO');
$name = $view->promptRequired('Nome');
$phone = $view->prompt('Telefone', '11-99999-9999');

$result = $controller->create($name, $phone);
if ($result['success']) {
    $view->success($result['message']);
} else {
    $view->error($result['message']);
}

$view->pressEnter();
$view->clear();
```

**Padrão:** Presentation Layer

---

## 🔄 Fluxo de Dados — Exemplo: Cadastrar

```
index.php
    ↓
MenuView::header()          → Exibe "CADASTRAR CONTATO"
    ↓
MenuView::promptRequired()  → Lê "João Silva"
MenuView::promptRequired()  → Lê "11987654321"
    ↓
ContactController::create()
    ├─ trim()               → "João Silva" ✓ não vazio
    ├─ trim()               → "11987654321" ✓ não vazio
    ├─ Repository::phoneExists() → false ✓ telefone único
    ├─ Repository::nextId()  → 1
    ├─ new Contact(1, 'João Silva', '11987654321')
    ├─ Repository::save()   → escreve em JSON
    └─ return ['success' => true, 'message' => '...']
    ↓
MenuView::success()         → Exibe "✓ Contato cadastrado..."
    ↓
MenuView::pressEnter()      → Aguarda ENTER
    ↓
index.php
    └─ volta ao loop do menu
```

---

## 🧪 Estrutura de Testes

Espelho de testes para cada classe:

```
src/Model/Contact.php
    ↓
tests/Model/ContactTest.php
    ├─ testContactCanBeCreated()
    ├─ testContactHasCorrectId()
    ├─ testContactNameCanBeChanged()
    └─ ... (10 testes)

src/Repository/ContactRepository.php
    ↓
tests/Repository/ContactRepositoryTest.php
    ├─ testRepositoryCreatesFileIfNotExists()
    ├─ testRepositoryCanSaveContact()
    ├─ testRepositoryDetectsExistingPhone()
    └─ ... (13 testes)

src/Controller/ContactController.php
    ↓
tests/Controller/ContactControllerTest.php
    ├─ testControllerCanCreateContact()
    ├─ testControllerRejectsEmptyName()
    ├─ testControllerCanEditOnlyName()
    └─ ... (16 testes)
```

**Total:** 39 testes automatizados

---

## 📐 Padrões de Design

| Padrão | Onde | Por quê |
|--------|------|---------|
| **MVC** | Model/View/Controller | Separação de responsabilidades |
| **Repository** | ContactRepository | Abstrai persistência |
| **Dependency Injection** | ContactController(repository) | Facilita testes, desacoplamento |
| **Factory** | Contact::fromArray() | Instanciação de array |
| **Data Transfer Object** | Contact | Transporta dados entre camadas |

---

## 📊 Responsabilidades

| Classe | Faz | NÃO Faz |
|--------|-----|---------|
| **Contact** | Armazena dados, serializa | Valida, persiste, UI |
| **Repository** | Acessa/persiste dados | Valida negócio, UI, orquestra |
| **Controller** | Valida negócio, orquestra | Acessa arquivo, exibe UI |
| **View** | Exibe UI, lê input | Lógica, persistência |

---

## 🔗 Dependências Entre Classes

```
index.php
    ├─ instancia MenuView
    ├─ instancia ContactRepository
    │   └─ instancia Contact (dentro de findAll/findById)
    ├─ instancia ContactController(repository)
    └─ loop: View ← Controller → Repository ← Model
```

**Sem dependências circulares** ✓

---

## 💡 Decisões Arquiteturais

### Por que Repository?
- Abstrai persistência (fácil trocar JSON por banco)
- Facilita testes (usar mock em testes)
- Responsabilidade única

### Por que separar View?
- UI não muda lógica
- Reutilizável (CLI, API, web)
- Testável separadamente

### Por que Model simples?
- Fácil de entender
- Sem lógica de negócio
- Focado em dados

### Por que Dependency Injection?
- Controller não cria Repository
- Facilita testes (passar mock)
- Desacoplado

---

## 🚀 Como Adicionar Nova Feature

**Exemplo: Adicionar campo "email" ao contato**

1. Modificar `Contact.php`:
   ```php
   private string $email;
   public function getEmail(): string { return $this->email; }
   public function setEmail(string $email): void { $this->email = $email; }
   public function toArray(): array { ... 'email' => $this->email ... }
   ```

2. Modificar `ContactRepository.php`:
   ```php
   // Já funciona (toArray/fromArray automaticamente)
   ```

3. Modificar `ContactController.php`:
   ```php
   public function create(string $name, string $phone, string $email): array {
       // Validar email
       // Salvar com email
   }
   ```

4. Modificar `MenuView.php`:
   ```php
   public function contactTable(array $contacts): void {
       // Adicionar coluna EMAIL na tabela
   }
   ```

5. Modificar `index.php`:
   ```php
   // Adicionar prompt para email em criar/editar
   ```

6. Adicionar testes:
   ```php
   // tests/Model/ContactTest.php
   public function testContactCanHaveEmail(): void { ... }
   
   // tests/Repository/ContactRepositoryTest.php
   // (já funciona)
   
   // tests/Controller/ContactControllerTest.php
   public function testControllerValidatesEmail(): void { ... }
   ```

---

## ✅ Checklist de Novo Componente

- [ ] Classe implementada em `src/`
- [ ] Método `__construct()` define dependências
- [ ] Cada método tem uma responsabilidade
- [ ] Sem lógica de UI em Model/Repository/Controller
- [ ] Teste espelho criado em `tests/`
- [ ] 90%+ cobertura de teste
- [ ] Commitado com `feat:` ou `fix:`
- [ ] Documentado neste arquivo

---

**Documento versionado com código. Revisar a cada mudança arquitetural.**
