<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Espace équipe v2 : plus d'astuces ; dossier « Bulletins de salaire » ; accès par personne ; suivi « lu / non lu ».
 */
class TeamSpaceV2 extends Migration
{
    public function up()
    {
        // 1) Les astuces disparaissent
        Schema::dropIfExists('team_tip_votes');
        Schema::dropIfExists('team_tips');

        // 2) Colonnes
        Schema::table('team_folders', function (Blueprint $t) {
            if (!Schema::hasColumn('team_folders', 'kind')) $t->string('kind', 12)->nullable();          // null | payslip
            if (!Schema::hasColumn('team_folders', 'restricted')) $t->boolean('restricted')->default(false);
        });
        Schema::table('team_documents', function (Blueprint $t) {
            if (!Schema::hasColumn('team_documents', 'restricted')) $t->boolean('restricted')->default(false);
            if (!Schema::hasColumn('team_documents', 'recipient_id')) $t->unsignedBigInteger('recipient_id')->nullable()->index(); // bulletin : le salarié
            if (!Schema::hasColumn('team_documents', 'period')) $t->string('period', 7)->nullable();     // bulletin : AAAA-MM
        });

        // 3) Qui peut voir (dossiers et documents restreints) et qui a lu
        if (!Schema::hasTable('team_acl')) {
            Schema::create('team_acl', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('type', 6);                 // folder | doc
                $t->unsignedBigInteger('entity_id');
                $t->unsignedBigInteger('user_id');
                $t->unique(['type', 'entity_id', 'user_id']);
                $t->index('user_id');
            });
        }
        if (!Schema::hasTable('team_reads')) {
            Schema::create('team_reads', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('document_id');
                $t->unsignedBigInteger('user_id');
                $t->timestamp('read_at')->nullable();
                $t->unique(['document_id', 'user_id']);
                $t->index('user_id');
            });
        }

        // 4) Dossier système « Bulletins de salaire »
        $has = DB::table('team_folders')->where('kind', 'payslip')->exists();
        if (!$has) {
            DB::table('team_folders')->insert(['name' => 'Bulletins de salaire', 'kind' => 'payslip', 'restricted' => 0,
                'created_by' => null, 'created_at' => now(), 'updated_at' => now()]);
        }

        // 5) Autorisation « bulletins de salaire » (comptes admin au départ)
        $id = DB::table('permissions')->where('key', 'team_payroll')->value('id');
        if (!$id) {
            $id = DB::table('permissions')->insertGetId(['key' => 'team_payroll', 'label' => 'Espace équipe : bulletins de salaire', 'created_at' => now(), 'updated_at' => now()]);
        }
        foreach (DB::table('users')->where('role', 'admin')->pluck('id') as $uid) {
            if (!DB::table('permission_user')->where('user_id', $uid)->where('permission_id', $id)->exists()) {
                DB::table('permission_user')->insert(['user_id' => $uid, 'permission_id' => $id]);
            }
        }

        // 6) Les documents déjà présents sont considérés comme lus (sinon tout le monde verrait une pastille énorme)
        $docIds = DB::table('team_documents')->pluck('id')->all();
        $userIds = DB::table('users')->pluck('id')->all();
        $rows = [];
        foreach ($docIds as $d) {
            foreach ($userIds as $u) {
                $rows[] = ['document_id' => $d, 'user_id' => $u, 'read_at' => now()];
                if (count($rows) >= 500) { DB::table('team_reads')->insertOrIgnore($rows); $rows = []; }
            }
        }
        if ($rows) DB::table('team_reads')->insertOrIgnore($rows);
    }

    public function down()
    {
        Schema::dropIfExists('team_reads');
        Schema::dropIfExists('team_acl');
        $id = DB::table('permissions')->where('key', 'team_payroll')->value('id');
        if ($id) {
            DB::table('permission_user')->where('permission_id', $id)->delete();
            DB::table('permissions')->where('id', $id)->delete();
        }
        // Les colonnes ajoutées et le dossier « Bulletins de salaire » sont conservés volontairement (on ne détruit pas de bulletins).
    }
}
