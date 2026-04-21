<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['call', 'email', 'meeting', 'task', 'note', 'follow_up']);
            $table->string('subject');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->datetime('due_date');
            $table->datetime('completed_at')->nullable();
            $table->foreignId('deal_id')->nullable()->constrained('deals')->onDelete('cascade');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->onDelete('cascade');
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->onDelete('cascade');
            $table->foreignId('assigned_to')->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->timestamps();
            
            $table->index(['tenant_id', 'due_date']);
            $table->index(['assigned_to', 'status', 'due_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('activities');
    }
};