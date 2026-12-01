<?php

require_once __DIR__ . '/../Repository/ContactRepository.php';

class ContactController
{
    private ContactRepository $repository;

    public function __construct(ContactRepository $repository)
    {
        $this->repository = $repository;
    }

    /** @return array{success: bool, message: string} */
    public function create(string $name, string $phone): array
    {
        $name  = trim($name);
        $phone = trim($phone);

        if ($name === '' || $phone === '') {
            return ['success' => false, 'message' => 'Nome e telefone sao obrigatorios.'];
        }

        if ($this->repository->phoneExists($phone)) {
            return ['success' => false, 'message' => 'Este telefone ja esta cadastrado.'];
        }

        $contact = new Contact($this->repository->nextId(), $name, $phone);
        $this->repository->save($contact);

        return ['success' => true, 'message' => 'Contato cadastrado com sucesso.'];
    }

    /** @return Contact[] */
    public function listAll(): array
    {
        return $this->repository->findAll();
    }

    /** @return Contact[] */
    public function search(string $term): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }
        return $this->repository->findByName($term);
    }

    /** @return array{success: bool, message: string} */
    public function edit(int $id, ?string $name, ?string $phone): array
    {
        $contact = $this->repository->findById($id);
        if ($contact === null) {
            return ['success' => false, 'message' => 'Contato nao encontrado.'];
        }

        $newName  = $name !== null ? trim($name) : $contact->getName();
        $newPhone = $phone !== null ? trim($phone) : $contact->getPhone();

        if ($newName === '') {
            return ['success' => false, 'message' => 'Nome nao pode estar vazio.'];
        }

        if ($newPhone === '') {
            return ['success' => false, 'message' => 'Telefone nao pode estar vazio.'];
        }

        if ($newPhone !== $contact->getPhone() && $this->repository->phoneExists($newPhone, $id)) {
            return ['success' => false, 'message' => 'Este telefone ja esta cadastrado em outro contato.'];
        }

        $contact->setName($newName);
        $contact->setPhone($newPhone);
        $this->repository->update($contact);

        return ['success' => true, 'message' => 'Contato atualizado com sucesso.'];
    }

    /** @return array{success: bool, message: string} */
    public function delete(int $id): array
    {
        $deleted = $this->repository->delete($id);

        if (!$deleted) {
            return ['success' => false, 'message' => 'Contato nao encontrado.'];
        }

        return ['success' => true, 'message' => 'Contato excluido com sucesso.'];
    }
}
