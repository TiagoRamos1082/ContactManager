<?php

require_once __DIR__ . '/../Model/Contact.php';

class ContactRepository
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;

        if (!file_exists($filePath)) {
            file_put_contents($filePath, json_encode([]));
        }
    }

    /** @return Contact[] */
    public function findAll(): array
    {
        $raw  = file_get_contents($this->filePath);
        $data = json_decode($raw, true) ?? [];

        return array_map(fn($item) => Contact::fromArray($item), $data);
    }

    public function findById(int $id): ?Contact
    {
        foreach ($this->findAll() as $contact) {
            if ($contact->getId() === $id) {
                return $contact;
            }
        }
        return null;
    }

    /** @return Contact[] */
    public function findByName(string $term): array
    {
        return array_values(array_filter(
            $this->findAll(),
            fn($c) => stripos($c->getName(), $term) !== false
        ));
    }

    public function phoneExists(string $phone, ?int $excludeId = null): bool
    {
        foreach ($this->findAll() as $contact) {
            if ($excludeId !== null && $contact->getId() === $excludeId) {
                continue;
            }
            if (trim($contact->getPhone()) === trim($phone)) {
                return true;
            }
        }
        return false;
    }

    public function save(Contact $contact): void
    {
        $all   = $this->findAll();
        $all[] = $contact;
        $this->persist($all);
    }

    public function update(Contact $updated): bool
    {
        $all   = $this->findAll();
        $found = false;

        foreach ($all as &$contact) {
            if ($contact->getId() === $updated->getId()) {
                $contact = $updated;
                $found   = true;
                break;
            }
        }
        unset($contact);

        if ($found) {
            $this->persist($all);
        }

        return $found;
    }

    public function delete(int $id): bool
    {
        $all      = $this->findAll();
        $filtered = array_values(array_filter($all, fn($c) => $c->getId() !== $id));

        if (count($filtered) === count($all)) {
            return false;
        }

        $this->persist($filtered);
        return true;
    }

    public function nextId(): int
    {
        $all = $this->findAll();
        if (empty($all)) {
            return 1;
        }
        return max(array_map(fn($c) => $c->getId(), $all)) + 1;
    }

    /** @param Contact[] $contacts */
    private function persist(array $contacts): void
    {
        $data = array_map(fn($c) => $c->toArray(), $contacts);
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
