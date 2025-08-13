<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInitialIslamicTables extends Migration
{
    public function up()
    {
        // users table already created by Breeze or default. But we update to ensure role + evidence fields exist
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('email'); // admin, imam, user
            }
            if (!Schema::hasColumn('users', 'approved')) {
                $table->boolean('approved')->default(true)->after('role'); // admin will set false for pending imam/admin
            }
            if (!Schema::hasColumn('users', 'evidence_path')) {
                $table->string('evidence_path')->nullable()->after('approved');
            }
        });

        Schema::create('registration_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('requested_role'); // 'imam' or 'admin'
            $table->text('message')->nullable();
            $table->string('evidence_path')->nullable();
            $table->enum('status',['pending','approved','denied'])->default('pending');
            $table->text('admin_message')->nullable();
            $table->timestamps();
        });

        Schema::create('masjids', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('contact_number')->nullable();
            $table->text('committee_info')->nullable();
            $table->decimal('latitude',10,7)->nullable();
            $table->decimal('longitude',10,7)->nullable();
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('country')->nullable();
            $table->foreignId('posted_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('qas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asked_by')->constrained('users')->onDelete('cascade');
            $table->text('question');
            $table->foreignId('answered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('answer')->nullable();
            $table->enum('status',['open','answered','closed'])->default('open');
            $table->timestamps();
        });

        Schema::create('namaz_timings', function (Blueprint $table) {
            $table->id();
            $table->string('country_code',10); // e.g. NP, IN, GB
            $table->text('timings_json'); // store JSON for Fajr,Dhuhr,... plus sunnat/nafil
            $table->timestamps();
        });

        Schema::create('islamic_contents', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'dua','surah','namaz_steps_male','namaz_steps_female','tasbih'
            $table->string('title')->nullable();
            $table->text('content')->nullable(); // can store HTML
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('islamic_contents');
        Schema::dropIfExists('namaz_timings');
        Schema::dropIfExists('qas');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('masjids');
        Schema::dropIfExists('registration_requests');

        // don't drop users table
        Schema::table('users', function (Blueprint $table) {
            // keep role in place (optional)
        });
    }
}
