<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'name')) {
                $table->string('name')->after('sku');
            }
            if (! Schema::hasColumn('products', 'category')) {
                $table->string('category')->nullable()->index()->after('name');
            }
            if (! Schema::hasColumn('products', 'raw_description')) {
                $table->text('raw_description')->nullable()->after('category');
            }
            if (! Schema::hasColumn('products', 'key_selling_points')) {
                $table->text('key_selling_points')->nullable()->after('raw_description');
            }
            if (! Schema::hasColumn('products', 'estimated_price')) {
                $table->decimal('estimated_price', 15, 2)->nullable()->after('key_selling_points');
            }
            if (! Schema::hasColumn('products', 'media_assets')) {
                $table->json('media_assets')->nullable()->after('estimated_price');
            }
            if (! Schema::hasColumn('products', 'status')) {
                $table->enum('status', ['draft', 'ready', 'archived'])->default('draft')->after('media_assets');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'name',
                'category',
                'raw_description',
                'key_selling_points',
                'estimated_price',
                'media_assets',
                'status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};