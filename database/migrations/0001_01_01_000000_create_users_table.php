<?php

declare(strict_types=1);

use App\Enums\Identity\Provider;
use App\Enums\Identity\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('users', static function (Blueprint $table): void {
            $table->ulid('id')->primary();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('handle')->unique();
            $table->string('avatar')->nullable();
            $table->string('provider')->default(Provider::GitHub);
            $table->string('role')->default(Role::Member);

            $table->text('provider_id')->unique();
            $table->text('access_token')->nullable();

            $table->rememberToken();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sessions', static function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignUlid('user_id')->nullable()->index()->constrained('users')->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
