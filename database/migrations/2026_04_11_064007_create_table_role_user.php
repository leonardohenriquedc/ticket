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
        Schema::create("table_role_user", function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("role_id");
            $table
                ->foreign("user_id")
                ->references("id")
                ->on("table_users")
                ->onDelete("cascade")
                ->onUpdate("cascade");
            $table
                ->foreign("role_id")
                ->references("id")
                ->on("table_roles")
                ->onDelete("cascade")
                ->onUpdate("cascade");
            $table->softDeletes();
            $table->index(["user_id", "role_id"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("table_role_user");
    }
};
