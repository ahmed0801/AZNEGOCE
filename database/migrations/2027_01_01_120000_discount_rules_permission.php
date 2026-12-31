<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Crée l'autorisation « Règles de remise » et la COCHE pour tous les comptes existants (à décocher compte par compte sur /users). */
class DiscountRulesPermission extends Migration
{
    public function up()
    {
        $id = DB::table('permissions')->where('key', 'discount_rules')->value('id');
        if (!$id) {
            $id = DB::table('permissions')->insertGetId(['key' => 'discount_rules', 'label' => 'Règles de remise', 'created_at' => now(), 'updated_at' => now()]);
        }
        $have = DB::table('permission_user')->where('permission_id', $id)->pluck('user_id')->all();
        $rows = [];
        foreach (array_diff(DB::table('users')->pluck('id')->all(), $have) as $uid) $rows[] = ['user_id' => $uid, 'permission_id' => $id];
        foreach (array_chunk($rows, 200) as $chunk) DB::table('permission_user')->insert($chunk);
    }

    public function down()
    {
        // on ne retire rien
    }
}
