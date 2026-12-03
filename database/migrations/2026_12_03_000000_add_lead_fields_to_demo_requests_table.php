<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demo_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('demo_requests', 'business_type')) {
                $table->string('business_type', 100)->nullable()->after('country');
            }
            if (! Schema::hasColumn('demo_requests', 'interested_solution')) {
                $table->string('interested_solution', 100)->nullable()->after('business_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('demo_requests', function (Blueprint $table) {
            $table->dropColumn(['business_type', 'interested_solution']);
        });
    }
};
