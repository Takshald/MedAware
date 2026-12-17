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
        Schema::table('medical_uploads', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('medical_uploads', 'original_name')) {
                $table->string('original_name')->after('file_name');
            }
            
            if (!Schema::hasColumn('medical_uploads', 'mime_type')) {
                $table->string('mime_type')->after('file_type');
            }
            
            if (!Schema::hasColumn('medical_uploads', 'description')) {
                $table->text('description')->nullable()->after('file_size');
            }
            
            // Add any other missing columns
            if (!Schema::hasColumn('medical_uploads', 'file_size')) {
                $table->bigInteger('file_size')->after('mime_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_uploads', function (Blueprint $table) {
            $table->dropColumn([
                'original_name',
                'mime_type', 
                'description',
                'file_size'
            ]);
        });
    }
};