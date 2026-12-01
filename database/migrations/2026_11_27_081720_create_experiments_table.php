
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('experiments', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('laboratory_id');
            $table->integer('material_id')->nullable();

            $table->foreign('laboratory_id')
                ->references('id')
                ->on('laboratories')
                ->cascadeOnDelete();

            $table->foreign('material_id')
                ->references('id')
                ->on('materials')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('objectives')->nullable();
            $table->longText('instructions')->nullable();
            $table->string('simulation_type')->nullable();

            $table->timestamps();

            $table->index(['laboratory_id', 'material_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiments');
    }
};
