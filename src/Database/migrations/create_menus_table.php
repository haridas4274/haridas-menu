<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create(config('menu.table_name'), function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('route')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('visibility')->default(true);
            $table->timestamps();
        });
        Schema::create(config('menu.pivot_table_name'), function (Blueprint $table) {
            $table->unsignedBigInteger('menu_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            // Composite primary key
            $table->primary(['menu_id', 'model_id', 'model_type'], 'model_has_menus_primary');
            // Index for fast searching
            $table->index(['model_id', 'model_type'], 'model_has_menus_model_id_model_type_index');
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists(config('menu.table_name'));
        Schema::dropIfExists(config('menu.pivot_table_name'));
    }
};
