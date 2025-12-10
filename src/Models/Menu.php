<?php

namespace Haridas\Menu\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Menu extends Model
{
    protected $table = config('menu.table_name');

    protected $fillable = [
        'title',
        'route',
        'icon',
        'parent_id',
        'order',
        'visibility'
    ];
    public function parents()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    public function models(): MorphToMany
    {
        return $this->morphedByMany(
            config('auth.providers.users.model'),
            'model',
            config('menu.pivot_table_name'),
            'menu_id',
            'model_id'
        );
    }
}
