<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("table_calls", function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("sector_id");
            $table->foreign("sector_id")->references("id")->on("table_sector");
            $table->unsignedBigInteger("user_id");
            $table->foreign("user_id")->references("id")->on("table_users");
            $table->text("description");
            $table->date("create_at");
            $table->enum("status", ["open", "close", "analyzing"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("table_calls");
    }
};
