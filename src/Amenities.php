<?php
namespace Bayut;

class Amenities extends BayutClient
{
    public function all(array $filters = []): array|null
    {
        return $this->get('/amenities', $filters);
    }
}
