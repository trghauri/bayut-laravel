<?php
namespace Bayut;

class Users extends BayutClient
{
    public function all(array $filters = []): array|null
    {
        return $this->get('/users', $filters);
    }

    public function create(array $data): array|null
    {
        return $this->post('/users', $data);
    }

    public function update(string|int $id, array $data): array|null
    {
        return $this->put("/users/{$id}", $data);
    }
}
