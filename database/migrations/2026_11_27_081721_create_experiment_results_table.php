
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
        Schema::create('experiment_results', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('user_id');
            $table->integer('experiment_id');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('experiment_id')
                ->references('id')
                ->on('experiments')
                ->cascadeOnDelete();

            $table->longText('observation')->nullable();
            $table->longText('conclusion')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->string('status')->default('in_progress');
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'experiment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiment_results');
    }
};
