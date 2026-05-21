<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('contact_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('company')->nullable();
            $table->string('service_type');
            $table->string('budget_range')->nullable();
            $table->string('project_deadline')->nullable();
            $table->string('preferred_contact')->default('whatsapp');
            $table->text('message');
            $table->boolean('accepted_privacy_terms')->default(false);
            $table->string('status')->default('new');
            $table->string('source_page')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
