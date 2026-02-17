<?php

namespace Enuenan\FontAwesomeBlade\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Enuenan\FontAwesomeBlade\FontAwesomeBlade
 */
class FontAwesomeBlade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Enuenan\FontAwesomeBlade\FontAwesomeBlade::class;
    }
}
