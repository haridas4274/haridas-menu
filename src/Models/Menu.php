<?php

namespace Haridas\Menu\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'title', 'route', 'icon', 'parent_id', 'order', 'visibility'
    ];
}
