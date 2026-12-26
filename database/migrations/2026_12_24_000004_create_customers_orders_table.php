<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void {
Schema::create('customers',function(Blueprint $t){$t->id();$t->string('name');$t->string('phone',30)->index();$t->text('address')->nullable();$t->timestamps();});
Schema::create('orders',function(Blueprint $t){$t->id();$t->foreignId('customer_id')->constrained()->cascadeOnDelete();$t->string('code')->unique();$t->text('address');$t->text('notes')->nullable();$t->unsignedInteger('subtotal');$t->unsignedInteger('total');$t->string('status')->default('menunggu_konfirmasi');$t->string('payment_method')->default('transfer_manual');$t->string('payment_status')->default('belum_dibayar');$t->timestamps();});
Schema::create('order_items',function(Blueprint $t){$t->id();$t->foreignId('order_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();$t->string('product_name');$t->string('size')->nullable();$t->string('color')->nullable();$t->unsignedInteger('quantity');$t->unsignedInteger('price');$t->unsignedInteger('subtotal');$t->timestamps();});
} public function down(): void {Schema::dropIfExists('order_items');Schema::dropIfExists('orders');Schema::dropIfExists('customers');}};
