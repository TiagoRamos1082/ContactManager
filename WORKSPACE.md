# Workspace — ContactManager

Configuração e setup do ambiente local.

---

## 🛠️ Setup Inicial

### 1. Clonar/Baixar Projeto
```bash
cd c:\Users\tiago.ramos\Desktop\KiroLearning\ContactManager
```

### 2. Instalar Dependências
```bash
# Se usar composer (opcional, para testes)
composer install
```

### 3. Verificar PHP
```bash
php -v
# Precisa: PHP 7.4+
```

---

## 🚀 Rodar Projeto

### Application
```bash
php index.php
```

### Testes
```bash
# Rodar todos
vendor/bin/phpunit

# Teste específico
vendor/bin/phpunit tests/Model/ContactTest.php

# Com coverage
vendor/bin/phpunit --coverage-html coverage/
```

---

## 📂 Estrutura de Arquivos

```
ContactManager/
├── src/                          # Código principal
│   ├── Model/Contact.php
│   ├── Repository/ContactRepository.php
│   ├── Controller/ContactController.php
│   └── View/MenuView.php
│
├── tests/                        # Testes (espelho de src)
│   ├── Model/ContactTest.php
│   ├── Repository/ContactRepositoryTest.php
│   ├── Controller/ContactControllerTest.php
│   └── bootstrap.php
│
├── data/                         # Persistência
│   └── contacts.json
│
├── index.php                     # Entry point
├── phpunit.xml                   # Config PHPUnit
├── README.md                     # Documentação
├── CONTRIBUTING.md               # Guia de contribuição
└── .gitignore                    # Git ignore
```

---

## 🔄 Git Workflow

### Ver commits
```bash
git log --oneline
```

### Novo commit (após feature)
```bash
git add src/Model/NovoArquivo.php tests/Model/NovoArquivoTest.php
git commit -m "feat: Nova funcionalidade"
```

### Branches (opcional)
```bash
git checkout -b feat/nova-feature
# ... trabalho ...
git add .
git commit -m "feat: Nova feature"
git checkout main
git merge feat/nova-feature
```

---

## ✅ Checklist Diário

Antes de começar:
- [ ] `git status` — ver mudanças
- [ ] `vendor/bin/phpunit` — testes passam?
- [ ] `php index.php` — app funciona?

Ao terminar a sessão:
- [ ] Testes passam
- [ ] Commits feitos
- [ ] README atualizado (se necessário)

---

## 🐛 Troubleshooting

### "cls" não funciona no terminal
Adiciona escape codes — já está feito em `MenuView.php`.

### Testes falhando
```bash
# Verificar sintaxe PHP
php -l src/Model/Contact.php

# Rodar teste com verbosidade
vendor/bin/phpunit --verbose
```

### Arquivo de dados corrompido
```bash
# Resetar dados
rm data/contacts.json
# App recriar na próxima execução
php index.php
```

### Composer não encontrado
```bash
# Instalar composer globalmente ou rodar local
php composer.phar install
```

---

## 📝 Notas

- Dados salvos em `data/contacts.json` (JSON puro, legível)
- Zero banco de dados (PHP puro)
- Zero dependências externas (exceto PHPUnit para testes)
- Testes rodam em temp files (não suja dados reais)

---

Pronto para trabalhar! 🚀
