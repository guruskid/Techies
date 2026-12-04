<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('connected_accounts', function (Blueprint $table) {
            $table->string('profile_url', 2048)->nullable()->after('avatar');
            $table->text('access_token')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('connected_accounts', function (Blueprint $table) {
            $table->dropColumn('profile_url');
            $table->text('access_token')->nullable(false)->change();
        });
    }
};
