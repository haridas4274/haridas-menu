<?php

namespace Haridas\Menu\Services;

use Haridas\Menu\Models\Menu;

class MenuService
{
    public function all()
    {
        return Menu::orderBy('order')->get();
    }
}
