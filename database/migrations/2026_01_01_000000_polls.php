<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function ($t) {
            $t->string('role')->default('analyst');
            $t->unique('name');
        });
        Schema::create('categories', function ($t) {
            $t->id();
            $t->string('title')->unique();
        });
        Schema::create('polls', function ($t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('title')->index();
            $t->text('description');
            $t->string('status')->default('draft')->index();
            $t->dateTime('starts_at')->nullable();
            $t->dateTime('ends_at')->nullable();
            $t->timestamps();
            $t->index('created_at');
            $t->softDeletes();
            $t->index('deleted_at');
        });
        Schema::create('questions', function ($t) {
            $t->id();
            $t->foreignId('poll_id')->constrained()->cascadeOnDelete();
            $t->string('text');
            $t->string('type');
            $t->boolean('required');
            $t->integer('position');
            foreach (['min_choices', 'max_choices', 'scale_max'] as $key) {
                $t->unsignedTinyInteger($key)->nullable();
            }
        });
        Schema::create('options', function ($t) {
            $t->id();
            $t->foreignId('question_id')->constrained()->cascadeOnDelete();
            $t->string('text', 128);
            $t->integer('position');
            $t->unique(['question_id', 'text']);
        });
        Schema::table('questions', fn ($t) => $t->foreignId('condition_id')->nullable()->constrained('options')->nullOnDelete());
        Schema::create('links', function ($t) {
            $t->id();
            $t->foreignId('poll_id')->constrained()->restrictOnDelete();
            $t->string('code', 8)->collation('utf8mb4_bin')->unique();
            $t->string('name', 64);
            $t->unsignedBigInteger('cap')->nullable();
            $t->dateTime('expires_at')->nullable();
            $t->boolean('active')->default(true);
            $t->unsignedBigInteger('visits')->default(0);
            $t->softDeletes();
        });
        Schema::create('responses', function ($t) {
            $t->id();
            $t->foreignId('link_id')->constrained()->restrictOnDelete();
            $t->string('ip', 45);
            $t->text('agent');
            $t->integer('duration');
            $t->boolean('suspicious')->index();
            $t->boolean('excluded')->default(false);
            $t->dateTime('created_at')->index();
            $t->string('nonce', 64)->unique();
        });
        Schema::create('answers', function ($t) {
            $t->id();
            $t->foreignId('response_id')->constrained()->cascadeOnDelete();
            $t->foreignId('question_id')->constrained()->restrictOnDelete();
            $t->string('question');
            $t->text('value')->nullable();
            $t->unique(['response_id', 'question_id']);
        });
        Schema::create('choices', function ($t) {
            $t->foreignId('answer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('option_id')->constrained()->restrictOnDelete();
            $t->string('label', 128);
            $t->primary(['answer_id', 'option_id']);
        });
        Schema::create('tokens', function ($t) {
            $t->id();
            $t->string('digest', 64)->unique();
            $t->dateTime('created_at');
        });
        Schema::create('audits', function ($t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->string('ip', 45);
            $t->string('action');
            $t->string('entity')->index();
            $t->unsignedBigInteger('entity_id');
            $t->json('changes');
            $t->dateTime('created_at')->index();
        });
    }

    public function down()
    {
        Schema::table('questions', fn ($t) => $t->dropForeign(['condition_id']));
        foreach (['audits', 'tokens', 'choices', 'answers', 'responses', 'links', 'options', 'questions', 'polls', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }Schema::table('users', function ($t) {
            $t->dropUnique(['name']);
            $t->dropColumn('role');
        });
    }
};
