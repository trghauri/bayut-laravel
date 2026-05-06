<?php
namespace Bayut\Facades;

use Illuminate\Support\Facades\Facade;

class Bayut extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'bayut';
    }
}
