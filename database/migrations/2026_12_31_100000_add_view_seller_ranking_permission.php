<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Nouvelle autorisation « view_seller_ranking » : voir le classement / top vendeurs et exporter les données par vendeur (Analytics).
 * Avant, c'était refusé uniquement au rôle « vendeur ». Pour ne rien changer au départ, on l'accorde à tous les comptes
 * existants qui ne sont pas « vendeur » ; ensuite, cochez / décochez sur la page /users.
 */
class AddViewSellerRankingPermission extends Migration
{
    public function up()
    {
        $key = 'view_seller_ranking';
        $id = DB::table('permissions')->where('key', $key)->value('id');
        if (!$id) {
            $id = DB::table('permissions')->insertGetId([
                'key' => $key, 'label' => 'Voir le classement des vendeurs', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $users = DB::table('users')->where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'vendeur');
        })->pluck('id');
        foreach ($users as $uid) {
            $exists = DB::table('permission_user')->where('user_id', $uid)->where('permission_id', $id)->exists();
            if (!$exists) DB::table('permission_user')->insert(['user_id' => $uid, 'permission_id' => $id]);
        }
    }

    public function down()
    {
        $id = DB::table('permissions')->where('key', 'view_seller_ranking')->value('id');
        if ($id) {
            DB::table('permission_user')->where('permission_id', $id)->delete();
            DB::table('permissions')->where('id', $id)->delete();
        }
    }
}
