<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();
            $table->string('invoice_no')->nullable();
            $table->tinyInteger('order_from')->nullable()->comment('1=>Web; 2=>Mobile App;');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('order_date');
            $table->timestamp('invoice_date')->nullable();
            $table->date('estimated_dd')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->string('delivery_method')->comment('1=>Home Delivery; 2=>Store Pickup')->nullable();
            $table->tinyInteger('payment_method')->nullable()->comment('1=>cash_on_delivery; 2=>bkash; 3=>nagad; 4=>sslcommerze');
            $table->tinyInteger('payment_status')->default(0)->comment('0=>Unpaid; 1=>Payment Success; 2=>Payment Failed');
            $table->string('trx_id')->nullable()->comment("Created By SodaiNagar");
            $table->string('bank_tran_id')->nullable()->comment("KEEP THIS bank_tran_id FOR REFUNDING ISSUE");
            $table->tinyInteger('order_status')->default(0)->comment('0=>pending/processing; 1=>confirmed/approved; 2=>dispatch to delivery man; 3=>intransit; 4=>delivered; 5=>return: 6=>cancel;');
            $table->double('sub_total')->default(0);
            $table->string('coupon_code')->nullable();
            $table->double('coupon_price')->nullable();
            $table->double('discount')->default(0);
            $table->double('reward_points_used')->default(0);
            $table->double('delivery_fee')->default(0);
            $table->double('vat')->default(0);
            $table->double('tax')->default(0);
            $table->double('total')->default(0);
            $table->longText('order_note')->comment("Order Note By Customer")->nullable();
            $table->longText('order_remarks')->nullable();
            $table->string('reference_code', 100)->nullable();
            $table->unsignedBigInteger('customer_src_type_id')->nullable();
            $table->unsignedBigInteger('outlet_id')->nullable();
            $table->string('slug')->unique();
            $table->tinyInteger('complete_order')->default(0)->comment('0=>Incomplete Order (Address Missing); 1=>Complete Order (Address Given)');
            $table->boolean('invoice_generated')->default(false);
            $table->double('round_off')->nullable()->comment('$roundOff will be negative if rounded up, positive if rounded down');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
