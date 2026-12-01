# AGENTS.md — Roteiro de Desenvolvimento

Guia para novos agentes/desenvolvedores assumirem o projeto ContactManager.

Este documento mapeia todo o contexto de desenvolvimento, decisões arquiteturais e padrões estabelecidos.

---

## 📖 Leia na Ordem

Para assumir o projeto, leia **nesta ordem**:

### 1. **docs/REQUISITOS.md** — O que o projeto faz
Comece aqui. Define:
- Requisitos funcionais (CRUD de contatos)
- Regras de negócio (validações, unicidade, etc)
- Restrições e comportamentos esperados

👉 **Depois de ler:** Você sabe o que a app faz e por quê.

---

### 2. **docs/CLASSES.md** — Como está estruturado
Leia para entender:
- Arquitetura MVC e responsabilidades
- Cada classe: o que faz, métodos, fluxo
- Padrões de design aplicados
- Estrutura de pastas

👉 **Depois de ler:** Você entende o "como" é organizado.

---

### 3. **docs/VISUAL.md** — A Interface
Consulte para:
- Fluxos de UI (menu, cadastro, edição, etc)
- Comportamentos esperados (clear, cores, confirmações)
- Exemplo de uso com screenshot ASCII
- Regras de formatação (tabelas, mensagens)

👉 **Depois de ler:** Você sabe como a aplicação se comporta visualmente.

---

## 🚀 Próximas Ações

Depois de ler toda a documentação:

### Configurar Ambiente
```bash
cd c:\Users\tiago.ramos\Desktop\KiroLearning\ContactManager

# Instalar dependências (testes)
composer install

# Rodar testes
vendor/bin/phpunit

# Testar app
php index.php
```

### Entender Histórico
```bash
git log --oneline
# Ver como projeto foi construído commit por commit
```

### Adicionar Feature
Siga o padrão em `CONTRIBUTING.md`:
1. Crie arquivo em `src/`
2. Crie teste espelho em `tests/`
3. Commit com `feat:` ou `fix:`

---

## 📂 Estrutura de Docs

```
ContactManager/
├── AGENTS.md              ← VOCÊ ESTÁ AQUI (início)
├── README.md              ← Overview rápido
│
├── docs/                  ← Documentação detalhada
│   ├── REQUISITOS.md      ← O que fazer
│   ├── CLASSES.md         ← Como está feito
│   ├── VISUAL.md          ← Como se vê
│   ├── CONTRIBUTING.md    ← Padrão de contribuição
│   └── WORKSPACE.md       ← Setup local
│
└── src/ + tests/ + ...    ← Código
```

---

## 🎯 Decisões Arquiteturais Principais

Lembre-se ao modificar:

1. **PHP Puro** — Zero dependências, exceto PHPUnit (dev)
2. **MVC Separado** — Model/Repository/Controller/View bem divididos
3. **JSON Persistence** — Arquivo local, sem banco de dados
4. **Testes Espelho** — Cada `src/` tem seu `tests/`
5. **Commits Contínuos** — Feature = múltiplos commits graduais
6. **Terminal UI** — ASCII/DOS style com cores ANSI

---

## 🔄 Padrão de Feature

Toda nova funcionalidade segue:

```bash
1. Implementar no Model/Repository/Controller/View
2. Criar testes (espelho em tests/)
3. Testar: vendor/bin/phpunit
4. Commit: git commit -m "feat: descrição"
5. Documentar: Atualizar REQUISITOS/CLASSES/VISUAL
6. Commit doc: git commit -m "docs: atualizar documentação"
```

---

## 🧪 Verificação Rápida

Antes de assumir tarefas, rode:

```bash
# Testes devem passar
vendor/bin/phpunit

# App deve funcionar
php index.php
# Menu > 2 > ENTER (listar contatos vazios)
# Menu > 1 > João > 11987654321 (cadastrar)
# Menu > 2 > ENTER (ver João na lista)
# Menu > 0 (sair)
```

Se tudo passar — você está pronto! ✅

---

## 📞 Contexto de Desenvolvimento

### Como começou
- Projeto iniciado do zero
- Arquitetura MVC planejada antes do código
- Implementação progressiva com commits
- Testes adicionados desde o início

### O que foi aprendido
- Importância de testes unitários desde início
- Commits contínuos facilitam review e rollback
- Documentação espelhada a código é essencial
- Padrões claros economizam decisões futuras

### Por que assim
Leia `CONTRIBUTING.md` e `WORKSPACE.md` para entender padrões.

---

## ✨ Próximas Features Sugeridas

(Manter em mente ao expandir):

1. **Export** — Exportar contatos em CSV/JSON
2. **Backup** — Backup automático de dados
3. **Validation** — Validar formato de telefone
4. **Sort** — Ordenar lista por nome/telefone
5. **Filter** — Filtros avançados
6. **Config** — Arquivo de configuração
7. **Logging** — Histórico de operações

---

## 🎓 Principios do Projeto

✓ **Simplicidade** — Código legível, sem over-engineering  
✓ **Testabilidade** — Tudo testável desde o início  
✓ **Documentação** — Código deve falar por si, docs explicam por quê  
✓ **Rastreabilidade** — Git history é contínuo e claro  
✓ **UX** — Interface intuitiva, sem surpresas  

---

## 🚨 NÃO Faça

- ❌ Modifique código sem teste
- ❌ Dê commit sem mensagem clara
- ❌ Ignore warnings do PHPUnit
- ❌ Hardcode dados em produção
- ❌ Pule a documentação

---

## 📚 Links Rápidos

| Documento | Para Saber |
|-----------|-----------|
| **docs/REQUISITOS.md** | O que sistema faz |
| **docs/CLASSES.md** | Como está estruturado |
| **docs/VISUAL.md** | Como funciona visualmente |
| **README.md** | Overview técnico |
| **docs/CONTRIBUTING.md** | Como contribuir |
| **docs/WORKSPACE.md** | Setup local e troubleshooting |
| **AGENTS.md** | ESTE ARQUIVO (roteiro) |

---

## 🏁 Checklist ao Assumir

- [ ] Li REQUISITOS.md
- [ ] Li CLASSES.md
- [ ] Li VISUAL.md
- [ ] Rodei `vendor/bin/phpunit` → ✅ passa
- [ ] Rodei `php index.php` → ✅ funciona
- [ ] Vi `git log --oneline` → entendi padrão de commits
- [ ] Li `CONTRIBUTING.md` → sei como adicionar feature
- [ ] Estou pronto! 🚀

---

**Bem-vindo ao ContactManager!** 👋

Qualquer dúvida, consulte a documentação e commits do git.

Boa sorte! 🎯
