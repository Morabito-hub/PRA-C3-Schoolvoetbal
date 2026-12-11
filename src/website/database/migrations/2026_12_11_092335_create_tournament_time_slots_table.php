
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournament_time_slots', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tournament_date_id')
                ->constrained('tournament_dates')
                ->cascadeOnDelete();

            $table->string('name', 100);
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedInteger('max_schools')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_time_slots');
    }
};
