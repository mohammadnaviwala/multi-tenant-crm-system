<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('value', 15, 2)->default(0);
            $table->enum('stage', ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'])->default('prospecting');
            $table->enum('probability', [0, 10, 20, 30, 40, 50, 60, 70, 80, 90, 100])->default(0);
            $table->date('expected_close_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->onDelete('set null');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->onDelete('set null');
            $table->foreignId('owner_id')->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['tenant_id', 'stage']);
            $table->index(['owner_id', 'stage']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('deals');
    }
};