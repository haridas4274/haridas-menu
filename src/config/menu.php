<?php

return [
    'table_name' => 'menus',

    'pivot_table_name' => 'model_has_menus',

     // this "true" menu should only assign model user can only seen the menu like \Models\User , \Models\Role
    'with_permission' => true,

    // extent this class if need custom model
    
    'model' => \Haridas\Menu\Models\Menu::class,
];
