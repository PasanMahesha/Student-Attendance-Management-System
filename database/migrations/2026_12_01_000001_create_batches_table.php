<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        $now = now();
        DB::table('batches')->insert(array_map(
            fn (string $name) => ['name' => $name, 'created_at' => $now, 'updated_at' => $now],
            ['2027 Batch', '2028 Batch', '2029 Batch'],
        ));

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('batch_id')->nullable()->after('id')->constrained()->restrictOnDelete();
        });

        // Students registered before batches existed are placed in the first batch.
        DB::table('students')->whereNull('batch_id')->update([
            'batch_id' => DB::table('batches')->where('name', '2027 Batch')->value('id'),
        ]);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('batch_id');
        });

        Schema::dropIfExists('batches');
    }
};
