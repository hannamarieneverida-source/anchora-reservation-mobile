
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('title')->default('Untitled Announcement');
            $table->longText('content')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->boolean('is_pinned')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'content',
                'status',
                'is_pinned',
            ]);
        });
    }
};
