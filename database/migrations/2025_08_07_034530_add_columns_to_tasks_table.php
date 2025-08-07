<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan kolom belum ada untuk menghindari error
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'user_id')) {
                // Tambahkan kolom user_id sebagai nullable terlebih dahulu
                $table->foreignId('user_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('tasks', 'due_date')) {
                $table->date('due_date')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('tasks', 'is_completed')) {
                $table->boolean('is_completed')->default(false)->after('due_date');
            }
        });

        // Hubungkan semua tugas yang ada ke user pertama
        $firstUser = User::first();
        if ($firstUser) {
            DB::table('tasks')->whereNull('user_id')->update(['user_id' => $firstUser->id]);
        }

        // Setelah data terisi, tambahkan foreign key dan jadikan kolom non-nullable
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'user_id')) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreignId('user_id')->nullable(false)->change(); // Ganti kolom menjadi non-nullable
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropColumn('due_date');
            $table->dropColumn('is_completed');
        });
    }
};
