
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['age_category', 'date']);

            $table->date('registration_deadline')->nullable();
            $table->boolean('is_open')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['registration_deadline', 'is_open']);

            $table->string('age_category');
            $table->date('date');
        });
    }
};
