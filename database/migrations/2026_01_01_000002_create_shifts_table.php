<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('vehicle_reg', 20)->default('RA02 TRA');
            $table->string('plant', 100)->default('Tamworth');
            $table->string('status', 20)->default('working'); // working, holiday, sick, rest

            $table->time('start_time')->nullable();
            $table->time('finish_time')->nullable();
            $table->unsignedSmallInteger('break_minutes')->default(45);
            $table->decimal('total_hours', 5, 2)->nullable();

            $table->unsignedInteger('start_miles')->nullable();
            $table->unsignedInteger('finish_miles')->nullable();
            $table->unsignedInteger('total_miles')->nullable();

            $table->decimal('diesel_litres', 6, 2)->nullable();
            $table->decimal('adblue_litres', 6, 2)->nullable();
            $table->unsignedSmallInteger('loads')->default(0);

            $table->decimal('overtime_hours', 4, 2)->nullable();
            $table->boolean('is_night_out')->default(false);

            $table->timestamps();
            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
