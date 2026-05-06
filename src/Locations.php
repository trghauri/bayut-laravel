<?php
namespace Bayut;

class Locations extends BayutClient
{
    public function all(array $filters = []): array|null
    {
        return $this->get('/locations', $filters);
    }
}
