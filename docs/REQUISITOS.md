# REQUISITOS.md — Especificação Funcional

Requisitos funcionais, regras de negócio e comportamentos esperados do ContactManager.

---

## 📋 Requisitos Funcionais

O sistema deve permitir:

### RF-1: Cadastrar Contato
- [ ] Usuário preenche nome e telefone
- [ ] Sistema valida campos obrigatórios
- [ ] Sistema verifica unicidade de telefone
- [ ] Se válido, contato é salvo em `data/contacts.json`
- [ ] Mensagem de sucesso é exibida
- [ ] Novo ID é gerado automaticamente (incremental)

**Exemplo de entrada:**
```
Nome: João Silva
Telefone: 11987654321
Resultado: ✓ Contato cadastrado com sucesso.
```

---

### RF-2: Listar Contatos
- [ ] Usuário seleciona opção "Listar"
- [ ] Sistema exibe todos os contatos em tabela formatada
- [ ] Tabela mostra: ID, Nome, Telefone
- [ ] Se vazio, exibe mensagem "Nenhum contato encontrado"

**Formato esperado:**
```
ID   NOME                      TELEFONE
-------------------------------------------------
1    João Silva                11987654321
2    Maria Santos              21999887766
```

---

### RF-3: Buscar Contato
- [ ] Usuário digita termo de busca
- [ ] Sistema busca por nome (parcial, case-insensitive)
- [ ] Resultados exibidos em tabela
- [ ] Se vazio, lista de resultados vazia (não erro)

**Comportamento:**
```
Buscar por: "silva"
Resultado:
ID   NOME                      TELEFONE
-------------------------------------------------
1    João Silva                11987654321
```

---

### RF-4: Editar Contato
- [ ] Usuário seleciona ID do contato
- [ ] Sistema exibe dados atuais como valores padrão
- [ ] Usuário preenche novos valores (ou deixa em branco)
- [ ] Se campo vazio → mantém valor anterior
- [ ] Se campo preenchido → atualiza com novo valor
- [ ] Sistema valida campos (não podem estar vazios após edição)
- [ ] Sistema verifica unicidade de telefone
- [ ] Se válido, contato é atualizado
- [ ] Mensagem de sucesso é exibida

**Comportamento:**
```
Contato atual:
ID: 1
Nome: João Silva
Telefone: 11987654321

Novo nome [João Silva]: João Silva Silva
Novo telefone [11987654321]: 
(deixa em branco = mantém 11987654321)

Resultado: ✓ Contato atualizado com sucesso.
```

---

### RF-5: Excluir Contato
- [ ] Usuário seleciona ID do contato
- [ ] Sistema exibe dados do contato
- [ ] Sistema solicita confirmação (s/n)
- [ ] Se "s" → contato removido, mensagem de sucesso
- [ ] Se "n" → operação cancelada, sem alteração
- [ ] Se ID não existe → mensagem de erro

**Comportamento:**
```
ID: 1
Nome: João Silva
Telefone: 11987654321

ATENCAO: Esta acao nao pode ser desfeita!
Deseja realmente excluir? (s/n) [n]: s

✓ Contato excluido com sucesso.
```

---

### RF-6: Sair
- [ ] Usuário seleciona opção "0"
- [ ] Terminal é limpo
- [ ] Mensagem de despedida é exibida
- [ ] Aplicação encerra

---

## 🎯 Regras de Negócio

### RN-1: Validação de Campos
- **Nome:** Obrigatório, não pode ser vazio
- **Telefone:** Obrigatório, não pode ser vazio
- Whitespace no início/fim é ignorado (trim)
- Ambos devem estar preenchidos em cadastro e edição

**Implementação:** `ContactController::create()` e `ContactController::edit()`

---

### RN-2: Unicidade de Telefone
- Um telefone não pode estar associado a mais de um contato
- Validação ocorre em:
  - Cadastro: rejeita se telefone já existe
  - Edição: rejeita se novo telefone já existe em outro contato
  - Edição: permite manter telefone atual
- Comparação é exata (após trim)

**Implementação:** `ContactRepository::phoneExists(phone, excludeId?)`

---

### RN-3: Duplicação de Nome
- Contatos **podem** ter nomes iguais
- Sistema não rejeita duplicação de nome
- Apenas telefones são únicos

**Exemplo válido:**
```
ID: 1, Nome: João Silva, Telefone: 11987654321
ID: 2, Nome: João Silva, Telefone: 21999887766
✓ Ambos permitidos
```

---

### RN-4: ID Incremental
- Cada contato tem ID único
- IDs começam em 1
- Novo contato recebe `max(IDs atuais) + 1`
- IDs não são reutilizados após exclusão

**Exemplo:**
```
Inicial: vazio
Cadastro 1: ID = 1
Cadastro 2: ID = 2
Exclusão ID 1: próximo será 3
```

---

### RN-5: Edição Parcial
- Ao editar, campos vazios preservam valor anterior
- **Apenas** campos preenchidos são atualizados
- Validação aplica-se ao resultado final (não pode ficar vazio)

**Exemplo:**
```
Contato: Nome = "João", Telefone = "11999999999"

Edição:
- Novo nome: [deixa vazio]
- Novo telefone: 11988888888

Resultado: Nome = "João" (mantém), Telefone = "11988888888" (atualiza)
```

---

### RN-6: Persistência
- Dados são salvos em `data/contacts.json`
- Formato: JSON array de objetos
- Cada contato: `{id, name, phone}`
- Carregamento automático ao iniciar
- Salvamento automático em CRUD

**Formato:**
```json
[
  {"id": 1, "name": "João Silva", "phone": "11987654321"},
  {"id": 2, "name": "Maria Santos", "phone": "21999887766"}
]
```

---

## 🚫 Restrições

- [ ] Sem banco de dados
- [ ] Sem dependências externas (apenas PHP puro)
- [ ] Sem framework web
- [ ] Terminal apenas (CLI)
- [ ] Sem autenticação/permissões
- [ ] Sem histórico de alterações
- [ ] Uma instância por vez (sem multiusuário)

---

## 🔄 Fluxos de Uso

### Fluxo 1: Cadastrar um novo contato
```
Menu Principal
↓
Opção: 1 (Cadastrar)
↓
Preencher Nome: João Silva
Preencher Telefone: 11987654321
↓
[Validar: campos preenchidos? sim]
[Validar: telefone único? sim]
↓
Salvar em JSON
↓
Exibir: ✓ Contato cadastrado com sucesso.
↓
Pressionar ENTER
↓
Menu Principal
```

---

### Fluxo 2: Editar um contato existente
```
Menu Principal
↓
Opção: 4 (Editar)
↓
Exibir lista de contatos
↓
Escolher ID: 1
↓
Exibir dados atuais com valores padrão
↓
Novo nome [João Silva]: [deixa vazio]
Novo telefone [11987654321]: 11988888888
↓
[Validar: campo vazio após edição? não]
[Validar: telefone único em outro contato? não]
↓
Atualizar em JSON
↓
Exibir: ✓ Contato atualizado com sucesso.
↓
Pressionar ENTER
↓
Menu Principal
```

---

### Fluxo 3: Excluir com cancelamento
```
Menu Principal
↓
Opção: 5 (Excluir)
↓
Exibir lista de contatos
↓
Escolher ID: 1
↓
Exibir dados do contato
Solicitar confirmação: Deseja realmente excluir? (s/n) [n]
↓
Usuário digita: n
↓
Exibir: ℹ Exclusao cancelada.
↓
Pressionar ENTER
↓
Menu Principal (contato MANTIDO)
```

---

## ✅ Critérios de Aceitação

Feature está **completa** quando:

- [ ] Todos os requisitos funcionais implementados
- [ ] Todas as regras de negócio validadas
- [ ] Testes unitários passam (100%)
- [ ] App testada manualmente (todos os fluxos)
- [ ] Documentação atualizada
- [ ] Commits feitos com mensagens claras
- [ ] Sem `var_dump()`, `dd()` ou logs de debug
- [ ] Código sem warnings do PHPUnit

---

## 📊 Matriz de Requisitos

| ID | Descrição | Tipo | Status | Teste |
|---|---|---|---|---|
| RF-1 | Cadastrar contato | Funcional | ✅ | ContactControllerTest::testControllerCanCreateContact |
| RF-2 | Listar contatos | Funcional | ✅ | ContactControllerTest::testControllerCanListAllContacts |
| RF-3 | Buscar contato | Funcional | ✅ | ContactControllerTest::testControllerCanSearchByName |
| RF-4 | Editar contato | Funcional | ✅ | ContactControllerTest::testControllerCanEditContact |
| RF-5 | Excluir contato | Funcional | ✅ | ContactControllerTest::testControllerCanDeleteContact |
| RF-6 | Sair | Funcional | ✅ | Manual |
| RN-1 | Validar campos | Negócio | ✅ | ContactControllerTest::testControllerRejectsEmptyName |
| RN-2 | Unicidade telefone | Negócio | ✅ | ContactRepositoryTest::testRepositoryDetectsExistingPhone |
| RN-3 | Duplicação nome | Negócio | ✅ | Manual |
| RN-4 | ID incremental | Negócio | ✅ | ContactRepositoryTest::testRepositoryGeneratesNextId |
| RN-5 | Edição parcial | Negócio | ✅ | ContactControllerTest::testControllerCanEditOnlyName |
| RN-6 | Persistência JSON | Negócio | ✅ | ContactRepositoryTest::testRepositoryCanSaveContact |

---

## 🎓 Notas Importantes

- Requisitos funcionais definem **O QUÊ** o sistema faz
- Regras de negócio definem **COMO** deve se comportar
- Restrições definem **O QUE EVITAR**
- Fluxos definem **QUANDO E POR QUÊ** cada ação ocorre

---

**Documento versionado com código. Atualizar em paralelo com novas features.**
