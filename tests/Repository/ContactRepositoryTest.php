<?php

use PHPUnit\Framework\TestCase;

class ContactRepositoryTest extends TestCase
{
    private ContactRepository $repository;
    private string $testFile;

    protected function setUp(): void
    {
        $this->testFile = sys_get_temp_dir() . '/contacts_test_' . uniqid() . '.json';
        $this->repository = new ContactRepository($this->testFile);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testFile)) {
            unlink($this->testFile);
        }
    }

    public function testRepositoryCreatesFileIfNotExists(): void
    {
        $this->assertFileExists($this->testFile);
    }

    public function testRepositoryCanSaveContact(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $contacts = $this->repository->findAll();
        $this->assertCount(1, $contacts);
        $this->assertEquals('João Silva', $contacts[0]->getName());
    }

    public function testRepositoryCanFindContactById(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $found = $this->repository->findById(1);
        $this->assertNotNull($found);
        $this->assertEquals('João Silva', $found->getName());
    }

    public function testRepositoryReturnsNullForNonexistentId(): void
    {
        $found = $this->repository->findById(999);
        $this->assertNull($found);
    }

    public function testRepositoryCanSearchByName(): void
    {
        $contact1 = new Contact(1, 'João Silva', '11987654321');
        $contact2 = new Contact(2, 'Maria Santos', '21999887766');
        $this->repository->save($contact1);
        $this->repository->save($contact2);

        $results = $this->repository->findByName('João');
        $this->assertCount(1, $results);
        $this->assertEquals('João Silva', $results[0]->getName());
    }

    public function testRepositorySearchIsPartial(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $results = $this->repository->findByName('Silva');
        $this->assertCount(1, $results);
    }

    public function testRepositorySearchIsCaseInsensitive(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $results = $this->repository->findByName('SILVA');
        $this->assertCount(1, $results);
    }

    public function testRepositoryDetectsExistingPhone(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $exists = $this->repository->phoneExists('11987654321');
        $this->assertTrue($exists);
    }

    public function testRepositoryDetectsNonexistentPhone(): void
    {
        $exists = $this->repository->phoneExists('11987654321');
        $this->assertFalse($exists);
    }

    public function testRepositoryIgnoresPhoneExistsForExcludedId(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $exists = $this->repository->phoneExists('11987654321', 1);
        $this->assertFalse($exists);
    }

    public function testRepositoryCanUpdateContact(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $contact->setName('João Silva Updated');
        $result = $this->repository->update($contact);

        $this->assertTrue($result);
        $updated = $this->repository->findById(1);
        $this->assertEquals('João Silva Updated', $updated->getName());
    }

    public function testRepositoryCanDeleteContact(): void
    {
        $contact = new Contact(1, 'João Silva', '11987654321');
        $this->repository->save($contact);

        $deleted = $this->repository->delete(1);
        $this->assertTrue($deleted);

        $contacts = $this->repository->findAll();
        $this->assertCount(0, $contacts);
    }

    public function testRepositoryGeneratesNextId(): void
    {
        $contact1 = new Contact(1, 'João Silva', '11987654321');
        $contact2 = new Contact(2, 'Maria Santos', '21999887766');
        $this->repository->save($contact1);
        $this->repository->save($contact2);

        $nextId = $this->repository->nextId();
        $this->assertEquals(3, $nextId);
    }

    public function testRepositoryStartsWithIdOneWhenEmpty(): void
    {
        $nextId = $this->repository->nextId();
        $this->assertEquals(1, $nextId);
    }
}
