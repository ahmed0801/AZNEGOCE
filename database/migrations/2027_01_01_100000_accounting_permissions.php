<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Crée les autorisations « Contrôle des soldes », « Export comptable » et « Aide TVA »
 * et les COCHE pour tous les comptes existants (elles se décochent ensuite compte par compte sur /users).
 * Les nouveaux comptes les reçoivent via le profil du rôle (toutes les cases cochées).
 */
class AccountingPermissions extends Migration
{
    public function up()
    {
        $perms = [
            'accounting_check'  => 'Contrôle des soldes',
            'accounting_export' => 'Export comptable',
            'accounting_vat'    => 'Aide TVA',
        ];
        $userIds = DB::table('users')->pluck('id')->all();
        foreach ($perms as $key => $label) {
            $id = DB::table('permissions')->where('key', $key)->value('id');
            if (!$id) {
                $id = DB::table('permissions')->insertGetId(['key' => $key, 'label' => $label, 'created_at' => now(), 'updated_at' => now()]);
            }
            $have = DB::table('permission_user')->where('permission_id', $id)->pluck('user_id')->all();
            $rows = [];
            foreach (array_diff($userIds, $have) as $uid) $rows[] = ['user_id' => $uid, 'permission_id' => $id];
            foreach (array_chunk($rows, 200) as $chunk) DB::table('permission_user')->insert($chunk);
        }
    }

    public function down()
    {
        // on ne retire rien : les autorisations restent attribuées
    }
}
