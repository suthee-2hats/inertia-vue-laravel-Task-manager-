
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('status')->default('todo');
            $table->string('priority')->default('medium');

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });

        // Preserve existing completion information.
        DB::table('tasks')
            ->where('is_completed', true)
            ->update([
                'status' => 'completed',
                'completed_at' => DB::raw('updated_at'),
            ]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('is_completed')->default(false);
        });

        DB::table('tasks')
            ->where('status', 'completed')
            ->update(['is_completed' => true]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');

            $table->dropColumn([
                'status',
                'priority',
                'start_date',
                'due_date',
                'completed_at',
            ]);
        });
    }
};
