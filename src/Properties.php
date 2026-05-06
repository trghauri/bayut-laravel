<?php
namespace Bayut;

class Properties extends BayutClient
{
    public function all(array $filters = []): array|null
    {
        return $this->get('/properties', $filters);
    }

    public function create(array $data): array|null
    {
        return $this->post('/properties', $data);
    }

    public function update(string|int $id, array $data): array|null
    {
        return $this->put("/properties/{$id}", $data);
    }

    public function delete(string|int $id, array $payload = []): array|null
    {
        return $this->deleteRequest("/properties/{$id}", $payload);
    }

    public function publish(string|int $id, array $data = []): array|null
    {
        return $this->post("/properties/{$id}/products/attach", $data);
    }

    public function validatePermit(string|int $id, string $permit): array|null
    {
        return $this->post("/properties/{$id}/permit/validate", [
            'permit_number' => $permit
        ]);
    }
}
