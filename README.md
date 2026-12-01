# ContactManager — CRUD de Contatos em PHP

Um gerenciador de contatos simples executado no terminal, desenvolvido em PHP puro com arquitetura MVC.

---

## 🚀 Iniciar

```bash
php index.php
```

---

## 📚 Documentação

**Comece aqui:** [`AGENTS.md`](AGENTS.md) — Roteiro para novos agentes  
**Mais detalhes:** [`docs/`](docs/) — Requisitos, arquitetura, visual

---

## 📋 Resumo Rápido

✓ Cadastrar, editar, excluir, listar e buscar contatos  
✓ Validação de campos obrigatórios  
✓ Telefone único (não pode duplicar)  
✓ Dados salvos em JSON local  
✓ Terminal UI com cores ANSI  
✓ Testes unitários automatizados  
✓ PHP 7.4+ puro (zero dependências)

---

## 🏗️ Arquitetura

**MVC + Repository Pattern:**
- **Model:** `Contact` — entidade
- **Repository:** Acesso a dados (JSON)
- **Controller:** Lógica de negócio
- **View:** Interface terminal

---

## 🧪 Testes

```bash
# Instalar (primeira vez)
composer install

# Rodar testes
vendor/bin/phpunit

# Coverage
vendor/bin/phpunit --coverage-html coverage/
```

**39 testes:** Model (10) + Repository (13) + Controller (16)

---

## 🔄 Git Workflow

Commits contínuos por feature:

```bash
git log --oneline
# Cada feature = múltiplos commits graduais
```

---

## 📂 Estrutura

```
ContactManager/
├── AGENTS.md              ← Novo? Comece aqui
├── README.md              ← Este arquivo
├── docs/                  ← Documentação detalhada
│   ├── REQUISITOS.md
│   ├── CLASSES.md
│   ├── VISUAL.md
│   ├── CONTRIBUTING.md
│   └── WORKSPACE.md
├── src/                   ← Código (MVC)
├── tests/                 ← Testes (espelho de src)
├── data/                  ← Dados (JSON)
└── index.php              ← Entry point
```

---

## 💾 Dados

**Arquivo:** `data/contacts.json`  
**Formato:** JSON com array de contatos  
**Auto-persist:** Salva automaticamente  

---

## ✨ Características

| Feature | Status |
|---------|--------|
| CRUD Completo | ✅ |
| Validação | ✅ |
| Unicidade Telefone | ✅ |
| Edição Parcial | ✅ |
| Confirmação Exclusão | ✅ |
| Cores Terminal | ✅ |
| Clear Screen | ✅ |
| Testes 100% | ✅ |

---

## 🎓 Para Novos Desenvolvedores

1. Leia [`AGENTS.md`](AGENTS.md)
2. Leia documentação em [`docs/`](docs/)
3. Rode testes: `vendor/bin/phpunit`
4. Teste app: `php index.php`
5. Contribua seguindo [`docs/CONTRIBUTING.md`](docs/CONTRIBUTING.md)

---

## 📞 Setup

**Requisitos:**
- PHP 7.4+
- Composer (para testes)

**Primeiro uso:**
```bash
cd ContactManager
composer install
vendor/bin/phpunit          # Testes devem passar
php index.php               # App deve funcionar
```

Veja [`docs/WORKSPACE.md`](docs/WORKSPACE.md) para troubleshooting.

---

## 📖 Mais Informações

- **O QUÊ:** [`docs/REQUISITOS.md`](docs/REQUISITOS.md)
- **COMO:** [`docs/CLASSES.md`](docs/CLASSES.md)
- **VISUAL:** [`docs/VISUAL.md`](docs/VISUAL.md)
- **Contribuir:** [`docs/CONTRIBUTING.md`](docs/CONTRIBUTING.md)
- **Desenvolvendo:** [`docs/WORKSPACE.md`](docs/WORKSPACE.md)

---

## 🤖 Desenvolvido com Kiro

Este projeto foi desenvolvido utilizando **[Kiro Crew](https://kiro.ai)** — um agente IA autônomo para desenvolvimento de software que oferece:

✨ Arquitetura assistida  
✨ Implementação guiada  
✨ Testes automatizados  
✨ Documentação integrada  
✨ Git workflow contínuo  

[Aprenda mais sobre Kiro](https://kiro.ai)

---

Pronto para usar! 🎯
