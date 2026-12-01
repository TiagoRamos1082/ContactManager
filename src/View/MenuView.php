<?php

class MenuView
{
    private const COLOR_RESET  = "\033[0m";
    private const COLOR_GREEN  = "\033[32m";
    private const COLOR_RED    = "\033[31m";
    private const COLOR_YELLOW = "\033[33m";
    private const COLOR_CYAN   = "\033[36m";

    private bool $supportsColor;

    public function __construct()
    {
        $this->supportsColor = $this->detectColorSupport();
    }

    private function detectColorSupport(): bool
    {
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        if ($isWindows) {
            return getenv('TERM') === 'xterm' || getenv('TERM') === 'xterm-256color';
        }
        return true;
    }

    private function color(string $text, string $colorCode): string
    {
        if (!$this->supportsColor) {
            return $text;
        }
        return $colorCode . $text . self::COLOR_RESET;
    }

    // ================================================================== output

    public function header(string $title): void
    {
        $this->line();
        echo str_pad("  " . $this->color($title, self::COLOR_CYAN), 26) . PHP_EOL;
        $this->line();
    }

    public function line(): void
    {
        echo "==========================" . PHP_EOL;
    }

    public function success(string $text): void
    {
        echo "  " . $this->color("✓", self::COLOR_GREEN) . " $text" . PHP_EOL;
    }

    public function error(string $text): void
    {
        echo "  " . $this->color("✗", self::COLOR_RED) . " $text" . PHP_EOL;
    }

    public function info(string $text): void
    {
        echo "  " . $this->color("ℹ", self::COLOR_YELLOW) . " $text" . PHP_EOL;
    }

    public function message(string $text): void
    {
        echo "  > $text" . PHP_EOL;
    }

    public function mainMenu(): void
    {
        $this->header('GERENCIADOR DE CONTATOS');
        echo PHP_EOL;
        echo "  1 - Cadastrar contato" . PHP_EOL;
        echo "  2 - Listar contatos"   . PHP_EOL;
        echo "  3 - Buscar contato"    . PHP_EOL;
        echo "  4 - Editar contato"    . PHP_EOL;
        echo "  5 - Excluir contato"   . PHP_EOL;
        echo "  0 - Sair"              . PHP_EOL;
        echo PHP_EOL;
    }

    /** @param Contact[] $contacts */
    public function contactTable(array $contacts): void
    {
        if (empty($contacts)) {
            $this->info('Nenhum contato encontrado.');
            return;
        }

        echo PHP_EOL;
        printf("  %-4s %-25s %-20s%s", 'ID', 'NOME', 'TELEFONE', PHP_EOL);
        echo "  " . str_repeat('-', 50) . PHP_EOL;

        foreach ($contacts as $c) {
            printf("  %-4d %-25s %-20s%s",
                $c->getId(),
                substr($c->getName(), 0, 24),
                substr($c->getPhone(), 0, 19),
                PHP_EOL
            );
        }

        echo PHP_EOL;
    }

    public function showContact(Contact $contact): void
    {
        echo PHP_EOL;
        echo "  " . $this->color("ID", self::COLOR_CYAN) . ": " . $contact->getId() . PHP_EOL;
        echo "  " . $this->color("Nome", self::COLOR_CYAN) . ": " . $contact->getName() . PHP_EOL;
        echo "  " . $this->color("Telefone", self::COLOR_CYAN) . ": " . $contact->getPhone() . PHP_EOL;
        echo PHP_EOL;
    }

    // ================================================================== input

    public function prompt(string $label, ?string $default = null): string
    {
        $suffix = $default !== null ? " [$default]" : "";
        echo "  $label$suffix: ";
        $input = trim((string) fgets(STDIN));
        return $input === '' ? ($default ?? '') : $input;
    }

    public function promptRequired(string $label): string
    {
        while (true) {
            echo "  $label: ";
            $input = trim((string) fgets(STDIN));
            if ($input !== '') {
                return $input;
            }
            $this->error('Campo obrigatorio.');
        }
    }

    public function promptOption(): string
    {
        echo "  " . $this->color("Opcao", self::COLOR_YELLOW) . ": ";
        return trim((string) fgets(STDIN));
    }

    public function pressEnter(): void
    {
        echo PHP_EOL . "  Pressione ENTER para continuar...";
        fgets(STDIN);
    }

    public function clear(): void
    {
        echo "\033[2J\033[;H";
    }

    public function separator(): void
    {
        echo PHP_EOL;
    }
}
