# Contribuindo — ContactManager

Guia para contribuir ao projeto com testes e commits contínuos.

---

## 📂 Estrutura de Arquivos

Espelho entre `src/` e `tests/`:

```
src/
├── Model/
│   └── Contact.php           → tests/Model/ContactTest.php
├── Repository/
│   └── ContactRepository.php → tests/Repository/ContactRepositoryTest.php
├── Controller/
│   └── ContactController.php → tests/Controller/ContactControllerTest.php
└── View/
    └── MenuView.php          (testes de CLI são visuais)
```

**Regra:** A cada novo arquivo em `src/`, criar teste espelho em `tests/`.

---

## 🧪 Testes Unitários

### Executar testes

```bash
# Instalar PHPUnit (primeira vez)
composer require phpunit/phpunit --dev

# Rodar testes
vendor/bin/phpunit

# Teste com coverage
vendor/bin/phpunit --coverage-html coverage/

# Teste arquivo específico
vendor/bin/phpunit tests/Model/ContactTest.php
```

### Estrutura de teste

```php
<?php

use PHPUnit\Framework\TestCase;

class MeuTest extends TestCase
{
    private MeuComponente $componente;

    protected function setUp(): void
    {
        // Preparar fixture antes de cada teste
        $this->componente = new MeuComponente();
    }

    protected function tearDown(): void
    {
        // Limpar após cada teste (arquivos, temp, etc)
    }

    public function testAlgo(): void
    {
        $result = $this->componente->fazer();
        $this->assertTrue($result);
    }

    public function testAlgoComAssertion(): void
    {
        $this->assertEquals(1, 1);
        $this->assertStringContainsString('texto', 'meu texto');
        $this->assertCount(3, [1, 2, 3]);
    }
}
```

### Cobertura esperada

- Model: 100% (apenas getters/setters)
- Repository: 100% (todas as operações CRUD)
- Controller: 90%+ (todas as validações)
- View: Visualmente (testes integrados manualmente)

---

## 🔄 Commits Contínuos

### Padrão de commit

**Formato:** `<tipo>: <descrição>`

**Tipos:**
- `feat:` — Nova funcionalidade
- `fix:` — Correção de bug
- `test:` — Testes sem código
- `refactor:` — Reorganização sem mudança de comportamento
- `docs:` — Documentação
- `style:` — Formatação (sem mudança lógica)

### Exemplos

```bash
git commit -m "feat: Add phone validation for duplicates"

git commit -m "test: Add ContactRepository phone uniqueness tests"

git commit -m "fix: Clear terminal properly on Windows"

git commit -m "refactor: Move validation logic to Controller"

git commit -m "docs: Update README with UX improvements"
```

### Roteiro de feature com commits

**1. Implementação + Testes**
```bash
git commit -m "feat: Add search by phone functionality"
git commit -m "test: Add ContactRepository search tests"
```

**2. Integração na View**
```bash
git commit -m "feat: Add search phone option to menu"
```

**3. Teste de Integração**
```bash
git commit -m "test: Add end-to-end search flow test"
```

**4. Documentação**
```bash
git commit -m "docs: Add search feature to README"
```

---

## 📋 Checklist para Nova Feature

Antes de fazer push:

- [ ] Código escrito e testado
- [ ] Testes unitários passando (`vendor/bin/phpunit`)
- [ ] Novo arquivo em `src/` tem teste espelho em `tests/`
- [ ] Nenhum `var_dump()`, `dd()` ou `print_r()` no código final
- [ ] Commits com mensagens claras
- [ ] README atualizado (se necessário)
- [ ] Sem arquivos `.json` de dados reais no git (usar `.gitignore`)

---

## 🚀 Fluxo de Trabalho

```
1. Criar feature branch (opcional)
   git checkout -b feat/nova-funcionalidade

2. Implementar + Testar
   vim src/Model/Novo.php
   vim tests/Model/NovoTest.php
   vendor/bin/phpunit

3. Commits graduais
   git add src/Model/Novo.php tests/Model/NovoTest.php
   git commit -m "feat: Add Novo class"

4. Merge/Push para main
   git checkout main
   git merge feat/nova-funcionalidade
   git push origin main

   (ou direto para main se trabalho solo)
```

---

## 🔍 Verificação Final

Antes de considerar feature "pronta":

```bash
# Rodar testes
vendor/bin/phpunit

# Verificar coverage
vendor/bin/phpunit --coverage-text

# Testar app manualmente
php index.php

# Ver histórico de commits
git log --oneline -5
```

---

## 📚 Recursos PHPUnit

- [PHPUnit Docs](https://phpunit.de/documentation.html)
- [Assertions](https://phpunit.de/manual/current/en/appendixes.assertions.html)
- [Fixtures](https://phpunit.de/manual/current/en/fixtures.html)

---

Bom desenvolvimento! 🚀
