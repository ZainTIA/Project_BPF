
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'condition')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('condition');
            });
        }

        if (Schema::hasColumn('order_items', 'product_condition')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('product_condition');
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('condition', [
                'like_new',
                'good',
                'fair'
            ])->default('good');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->enum('product_condition', [
                'like_new',
                'good',
                'fair'
            ])->default('good');
        });
    }
};
