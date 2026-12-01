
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
        Schema::create('jitsi_calls', function (Blueprint $table) {
            $table->increments('id');

            $table->uuid('call_id')->unique();
            $table->string('room_name')->unique();

            $table->integer('student_id')->nullable();
            $table->integer('admin_id')->nullable();
            $table->integer('experiment_id')->nullable();

            $table->foreign('student_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('admin_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('experiment_id')
                ->references('id')
                ->on('experiments')
                ->nullOnDelete();

            $table->string('caller_name');
            $table->string('topic');
            $table->text('notes')->nullable();

            $table->string('status')
                ->default('ringing')
                ->index();

            $table->string('reject_reason')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jitsi_calls');
    }
};
