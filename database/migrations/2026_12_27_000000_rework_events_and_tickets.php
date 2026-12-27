<?php

use App\Models\Ticket;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

/** Keeps existing users, events and paid tickets. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['attendee', 'organizer', 'admin'] as $role) {
            Role::findOrCreate($role, 'web');
        }
        $roles = DB::table('roles')->pluck('id', 'name');
        foreach (DB::table('users')->get(['id', 'role']) as $user) {
            DB::table('model_has_roles')->where('model_id', $user->id)->where('model_type', 'App\Models\User')->delete();
            DB::table('model_has_roles')->insert(['role_id' => $roles[$user->role] ?? $roles['attendee'], 'model_type' => 'App\Models\User', 'model_id' => $user->id]);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
        Schema::table('users', fn (Blueprint $table) => $table->string('phone')->nullable()->change());

        Schema::table('events', function (Blueprint $table) {
            $table->string('category')->default('concert')->index();
            $table->unsignedInteger('capacity')->default(100);
            $table->index('date_start');
        });
        Schema::table('events', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->string('image')->nullable()->change();
        });
        // Images used to be stored under their original name in "img".
        DB::table('events')->whereNotNull('image')->update(['image' => DB::raw(DB::getDriverName() === 'mysql' ? "concat('img/', image)" : "'img/' || image")]);

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('code', 8)->nullable()->unique();
            $table->string('stripe_session')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
        });
        foreach (DB::table('tickets')->get() as $ticket) {
            DB::table('tickets')->where('id', $ticket->id)->update([
                'code' => Ticket::newCode(),
                'paid_at' => $ticket->payedBolean ? $ticket->updated_at : null,
            ]);
        }
        Schema::table('tickets', fn (Blueprint $table) => $table->dropColumn(['payedBolean', 'pdf', 'ticket_type']));
    }

    public function down(): void
    {
        throw new RuntimeException('This migration cannot be reversed.');
    }
};
