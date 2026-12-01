<?php

use PHPUnit\Framework\TestCase;

class ContactControllerTest extends TestCase
{
    private ContactController $controller;
    private ContactRepository $repository;
    private string $testFile;

    protected function setUp(): void
    {
        $this->testFile = sys_get_temp_dir() . '/contacts_controller_test_' . uniqid() . '.json';
        $this->repository = new ContactRepository($this->testFile);
        $this->controller = new ContactController($this->repository);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testFile)) {
            unlink($this->testFile);
        }
    }

    public function testControllerCanCreateContact(): void
    {
        $result = $this->controller->create('João Silva', '11987654321');

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('cadastrado', $result['message']);
    }

    public function testControllerRejectsEmptyName(): void
    {
        $result = $this->controller->create('', '11987654321');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('obrigatorio', $result['message']);
    }

    public function testControllerRejectsEmptyPhone(): void
    {
        $result = $this->controller->create('João Silva', '');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('obrigatorio', $result['message']);
    }

    public function testControllerRejectsDuplicatePhone(): void
    {
        $this->controller->create('João Silva', '11987654321');
        $result = $this->controller->create('Maria Santos', '11987654321');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('ja esta cadastrado', $result['message']);
    }

    public function testControllerCanListAllContacts(): void
    {
        $this->controller->create('João Silva', '11987654321');
        $this->controller->create('Maria Santos', '21999887766');

        $contacts = $this->controller->listAll();
        $this->assertCount(2, $contacts);
    }

    public function testControllerCanSearchByName(): void
    {
        $this->controller->create('João Silva', '11987654321');
        $this->controller->create('Maria Santos', '21999887766');

        $results = $this->controller->search('João');
        $this->assertCount(1, $results);
        $this->assertEquals('João Silva', $results[0]->getName());
    }

    public function testControllerReturnsEmptySearchForBlankTerm(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $results = $this->controller->search('');
        $this->assertCount(0, $results);
    }

    public function testControllerCanEditContact(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $result = $this->controller->edit(1, 'João Silva Editado', '11987654321');
        $this->assertTrue($result['success']);

        $contact = $this->repository->findById(1);
        $this->assertEquals('João Silva Editado', $contact->getName());
    }

    public function testControllerCanEditOnlyName(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $result = $this->controller->edit(1, 'João Novo', null);
        $this->assertTrue($result['success']);

        $contact = $this->repository->findById(1);
        $this->assertEquals('João Novo', $contact->getName());
        $this->assertEquals('11987654321', $contact->getPhone());
    }

    public function testControllerCanEditOnlyPhone(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $result = $this->controller->edit(1, null, '11999999999');
        $this->assertTrue($result['success']);

        $contact = $this->repository->findById(1);
        $this->assertEquals('João Silva', $contact->getName());
        $this->assertEquals('11999999999', $contact->getPhone());
    }

    public function testControllerRejectsEditWithEmptyFields(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $result = $this->controller->edit(1, '', null);
        $this->assertFalse($result['success']);
    }

    public function testControllerRejectsEditToExistingPhone(): void
    {
        $this->controller->create('João Silva', '11987654321');
        $this->controller->create('Maria Santos', '21999887766');

        $result = $this->controller->edit(1, 'João', '21999887766');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('ja esta cadastrado', $result['message']);
    }

    public function testControllerCanDeleteContact(): void
    {
        $this->controller->create('João Silva', '11987654321');

        $result = $this->controller->delete(1);
        $this->assertTrue($result['success']);

        $contacts = $this->controller->listAll();
        $this->assertCount(0, $contacts);
    }

    public function testControllerRejectsDeleteNonexistent(): void
    {
        $result = $this->controller->delete(999);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('nao encontrado', $result['message']);
    }
}
