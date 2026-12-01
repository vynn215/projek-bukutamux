<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('receptionist')->after('email'); // super_admin | receptionist
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type')->default('office'); // office | event
            $t->dateTime('starts_at')->nullable();
            $t->string('location')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('show_wishes')->default(false);       // ucapan/doa + RSVP + live wall
            $t->boolean('require_nda')->default(false);
            $t->boolean('require_selfie')->default(false);
            $t->boolean('require_signature')->default(false);
            $t->boolean('ask_host')->default(false);          // isi tuan rumah yang dituju
            $t->boolean('auto_print_badge')->default(false);
            $t->text('nda_text')->nullable();
            $t->json('custom_fields')->nullable();
            $t->timestamps();
        });

        Schema::create('guests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('code', 16)->unique();                    // isi QR Code
            $t->string('client_uuid', 64)->nullable()->unique(); // idempotensi sinkron offline
            $t->string('name');
            $t->string('phone', 30)->nullable();
            $t->string('email')->nullable();
            $t->string('institution')->nullable();
            $t->string('address')->nullable();
            $t->string('purpose')->nullable();
            $t->string('category')->default('regular');          // vip | regular
            $t->string('host_name')->nullable();
            $t->string('host_phone', 30)->nullable();
            $t->string('host_email')->nullable();
            $t->string('status')->default('invited');            // invited | checked_in | checked_out
            $t->string('rsvp')->nullable();                      // yes | no | maybe
            $t->unsignedSmallInteger('pax')->default(1);
            $t->text('message')->nullable();
            $t->boolean('message_approved')->default(true);
            $t->string('selfie_path')->nullable();
            $t->string('signature_path')->nullable();
            $t->string('source')->default('walkin');             // walkin | invited | offline
            $t->json('custom')->nullable();
            $t->timestamp('nda_accepted_at')->nullable();
            $t->timestamp('invited_at')->nullable();
            $t->timestamp('checked_in_at')->nullable();
            $t->timestamp('checked_out_at')->nullable();
            $t->timestamps();
            $t->index('status');
            $t->index('checked_in_at');
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('events');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
