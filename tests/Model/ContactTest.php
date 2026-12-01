<?php

use PHPUnit\Framework\TestCase;

class ContactTest extends TestCase
{
    private Contact $contact;

    protected function setUp(): void
    {
        $this->contact = new Contact(1, 'João Silva', '11987654321');
    }

    public function testContactCanBeCreated(): void
    {
        $this->assertInstanceOf(Contact::class, $this->contact);
    }

    public function testContactHasCorrectId(): void
    {
        $this->assertEquals(1, $this->contact->getId());
    }

    public function testContactHasCorrectName(): void
    {
        $this->assertEquals('João Silva', $this->contact->getName());
    }

    public function testContactHasCorrectPhone(): void
    {
        $this->assertEquals('11987654321', $this->contact->getPhone());
    }

    public function testContactNameCanBeChanged(): void
    {
        $this->contact->setName('Maria Santos');
        $this->assertEquals('Maria Santos', $this->contact->getName());
    }

    public function testContactPhoneCanBeChanged(): void
    {
        $this->contact->setPhone('21999887766');
        $this->assertEquals('21999887766', $this->contact->getPhone());
    }

    public function testContactCanBeConvertedToArray(): void
    {
        $array = $this->contact->toArray();

        $this->assertIsArray($array);
        $this->assertEquals(1, $array['id']);
        $this->assertEquals('João Silva', $array['name']);
        $this->assertEquals('11987654321', $array['phone']);
    }

    public function testContactCanBeCreatedFromArray(): void
    {
        $data = [
            'id'    => 2,
            'name'  => 'Ana Costa',
            'phone' => '31998765432',
        ];

        $contact = Contact::fromArray($data);

        $this->assertEquals(2, $contact->getId());
        $this->assertEquals('Ana Costa', $contact->getName());
        $this->assertEquals('31998765432', $contact->getPhone());
    }
}
