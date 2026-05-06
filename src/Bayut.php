<?php
namespace Bayut;

class Bayut
{
    protected ?string $token;

    public function __construct(?string $token = null)
    {
        $this->token = $token;
    }

    public static function account(?string $token = null): self
    {
        return new self($token);
    }

    public function users(): Users
    {
        return new Users($this->token);
    }

    public function properties(): Properties
    {
        return new Properties($this->token);
    }

    public function amenities(): Amenities
    {
        return new Amenities($this->token);
    }

    public function locations(): Locations
    {
        return new Locations($this->token);
    }
}
