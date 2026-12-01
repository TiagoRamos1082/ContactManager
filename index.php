<?php

require_once __DIR__ . '/src/Model/Contact.php';
require_once __DIR__ . '/src/Repository/ContactRepository.php';
require_once __DIR__ . '/src/Controller/ContactController.php';
require_once __DIR__ . '/src/View/MenuView.php';

$dataFile   = __DIR__ . '/data/contacts.json';
$repository = new ContactRepository($dataFile);
$controller = new ContactController($repository);
$view       = new MenuView();

$view->clear();

while (true) {
    $view->clear();
    $view->mainMenu();
    $option = $view->promptOption();

    switch ($option) {
        // -------------------------------------------------- 1. Cadastrar
        case '1':
            $view->clear();
            $view->header('CADASTRAR CONTATO');
            $view->separator();
            $name  = $view->promptRequired('Nome');
            $phone = $view->promptRequired('Telefone');
            $result = $controller->create($name, $phone);
            $view->separator();
            if ($result['success']) {
                $view->success($result['message']);
            } else {
                $view->error($result['message']);
            }
            $view->separator();
            $view->pressEnter();
            break;

        // -------------------------------------------------- 2. Listar
        case '2':
            $view->clear();
            $view->header('LISTA DE CONTATOS');
            $contacts = $controller->listAll();
            $view->contactTable($contacts);
            $view->pressEnter();
            break;

        // -------------------------------------------------- 3. Buscar
        case '3':
            $view->clear();
            $view->header('BUSCAR CONTATO');
            $view->separator();
            $term     = $view->prompt('Nome (parcial)');
            $contacts = $controller->search($term);
            $view->separator();
            $view->contactTable($contacts);
            $view->pressEnter();
            break;

        // -------------------------------------------------- 4. Editar
        case '4':
            $view->clear();
            $view->header('EDITAR CONTATO');
            $view->separator();
            $contacts = $controller->listAll();
            $view->contactTable($contacts);

            if (empty($contacts)) {
                $view->pressEnter();
                break;
            }

            $id = (int) $view->promptRequired('ID do contato');
            $contact = $repository->findById($id);

            if ($contact === null) {
                $view->error('Contato nao encontrado.');
                $view->pressEnter();
                break;
            }

            $view->separator();
            $view->info('Deixe em branco para manter o valor atual.');
            $view->showContact($contact);

            $newName  = $view->prompt('Novo nome', $contact->getName());
            $newPhone = $view->prompt('Novo telefone', $contact->getPhone());

            $result = $controller->edit($id, $newName ?: null, $newPhone ?: null);
            $view->separator();
            if ($result['success']) {
                $view->success($result['message']);
            } else {
                $view->error($result['message']);
            }
            $view->separator();
            $view->pressEnter();
            break;

        // -------------------------------------------------- 5. Excluir
        case '5':
            $view->clear();
            $view->header('EXCLUIR CONTATO');
            $view->separator();
            $contacts = $controller->listAll();
            $view->contactTable($contacts);

            if (empty($contacts)) {
                $view->pressEnter();
                break;
            }

            $id      = (int) $view->promptRequired('ID do contato');
            $contact = $repository->findById($id);

            if ($contact === null) {
                $view->error('Contato nao encontrado.');
                $view->pressEnter();
                break;
            }

            $view->separator();
            $view->showContact($contact);
            $view->error('ATENCAO: Esta acao nao pode ser desfeita!');
            $confirm = $view->prompt('Deseja realmente excluir? (s/n)', 'n');

            if (strtolower($confirm) !== 's') {
                $view->info('Exclusao cancelada.');
                $view->separator();
                $view->pressEnter();
                break;
            }

            $result = $controller->delete($id);
            $view->separator();
            if ($result['success']) {
                $view->success($result['message']);
            } else {
                $view->error($result['message']);
            }
            $view->separator();
            $view->pressEnter();
            break;

        // -------------------------------------------------- 0. Sair
        case '0':
            $view->clear();
            $view->header('ATE LOGO!');
            echo PHP_EOL;
            exit(0);

        default:
            $view->message('Opcao invalida.');
            $view->pressEnter();
            break;
    }
}
