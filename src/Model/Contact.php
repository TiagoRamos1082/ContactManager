<?php

class Contact
{
    private int $id;
    private string $name;
    private string $phone;

    public function __construct(int $id, string $name, string $phone)
    {
        $this->id    = $id;
        $this->name  = $name;
        $this->phone = $phone;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function toArray(): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'phone' => $this->phone,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self((int) $data['id'], $data['name'], $data['phone']);
    }
}
