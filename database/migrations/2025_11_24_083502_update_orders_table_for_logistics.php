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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['total', 'address', 'phone']);
            $table->text('pickup_location');
            $table->text('delivery_location');
            $table->text('items_description');
            $table->decimal('estimated_value', 10, 2)->nullable();
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('special_instructions')->nullable();
            $table->dropForeign(['rider_id']);
            $table->foreign('rider_id')->references('id')->on('users')->onDelete('set null');
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'assigned', 'picked_up', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
