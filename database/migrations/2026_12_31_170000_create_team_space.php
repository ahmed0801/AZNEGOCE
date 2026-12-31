<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * « Espace équipe » : dossiers, documents (fichier / lien / note), astuces + votes « utile ».
 * Deux autorisations : team_space (accès + ajout) et team_space_manage (modérer : tout supprimer, épingler).
 * Au départ elles ne sont données qu'aux comptes « admin » ; les autres se cochent sur la page /users.
 */
class CreateTeamSpace extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('team_folders')) {
            Schema::create('team_folders', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('name', 80);
                $t->unsignedBigInteger('created_by')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('team_documents')) {
            Schema::create('team_documents', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('folder_id')->nullable()->index();
                $t->string('kind', 10);                       // file | link | note
                $t->string('title', 150);
                $t->text('description')->nullable();
                $t->string('url', 500)->nullable();
                $t->string('file_path', 255)->nullable();      // relatif au disque « local » (storage/app), jamais public
                $t->string('file_name', 255)->nullable();
                $t->unsignedBigInteger('file_size')->nullable();
                $t->boolean('pinned')->default(false);
                $t->unsignedInteger('downloads')->default(0);
                $t->unsignedBigInteger('created_by')->nullable()->index();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('team_tips')) {
            Schema::create('team_tips', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('title', 150);
                $t->text('body');
                $t->string('category', 30)->default('ERP');
                $t->unsignedBigInteger('created_by')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('team_tip_votes')) {
            Schema::create('team_tip_votes', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('tip_id');
                $t->unsignedBigInteger('user_id');
                $t->timestamps();
                $t->unique(['tip_id', 'user_id']);
            });
        }

        // Autorisations
        $perms = ['team_space' => 'Espace équipe : accès et ajout', 'team_space_manage' => 'Espace équipe : modérer'];
        foreach ($perms as $key => $label) {
            $id = DB::table('permissions')->where('key', $key)->value('id');
            if (!$id) {
                $id = DB::table('permissions')->insertGetId(['key' => $key, 'label' => $label, 'created_at' => now(), 'updated_at' => now()]);
            }
            $users = DB::table('users')->where('role', 'admin')->pluck('id');
            foreach ($users as $uid) {
                $has = DB::table('permission_user')->where('user_id', $uid)->where('permission_id', $id)->exists();
                if (!$has) DB::table('permission_user')->insert(['user_id' => $uid, 'permission_id' => $id]);
            }
        }

        // Astuces de départ (seulement si la table est vide)
        if (DB::table('team_tips')->count() === 0) {
            $now = now();
            $tips = [
                ['Portail', 'Mettre en avant des articles précis',
                 "Marques vedettes → raccourci → « Articles précis » : collez ou importez une liste (une seule colonne : référence ou réf. d'appel). Le portail n'affiche alors que ces articles quand le client clique sur le raccourci. Idéal pour une promo, un kit ou une gamme du moment."],
                ['Portail', "Retour demandé par un client : une seule action",
                 "Sur une demande de retour, « Remplacer et créer le retour » ouvre directement la création du retour dans l'ERP. Le stock est mis à jour dès la création du retour, vérifiez donc les quantités avant de valider."],
                ['Ventes', "Un BL facturé ne se retourne pas : on passe par un avoir",
                 "Le portail ne propose les retours que sur les BL non facturés. Si le client veut rendre une pièce d'un BL déjà facturé, la bonne voie est l'avoir ; expliquez-le-lui avec la mention « contactez-nous » affichée sur la page."],
                ['Ventes', 'Avant de relancer un impayé, envoyez le relevé',
                 "Le client peut télécharger son relevé de compte en PDF depuis le portail. Un relevé à jour règle souvent la discussion (« je n'ai pas reçu cette facture ») avant même la relance."],
                ['Portail', "Le paiement en ligne se règle client par client",
                 "Le bouton « Payer » n'apparaît que si le paiement en ligne est activé globalement ET si la case « Peut payer ses factures en ligne (carte) » est cochée sur la fiche du client. Commencez par 2 ou 3 clients de confiance."],
                ['ERP', 'Retirer ce que vous n’utilisez pas',
                 "Paramètres → Modules : si vous ne faites pas de tournées, désactivez-les. Les boutons, menus et camions de lignes disparaissent, l'écran est plus clair pour toute l'équipe."],
                ['ERP', 'Donner à chacun ce qu’il lui faut',
                 "Sur la page Utilisateurs & autorisations, « Profil du rôle » coche d'un coup les droits habituels d'un vendeur, d'un comptable, etc. Décochez ensuite ce qui ne doit pas être permis : c'est plus rapide que de tout cocher à la main."],
                ['Organisation', "Épinglez ce que tout le monde doit voir",
                 "Dans les documents, épinglez le tarif du jour, la procédure de caisse ou la liste des astreintes : les éléments épinglés restent en haut de leur dossier. Une astuce utile ? Cliquez « Utile » : les plus votées remontent en premier."],
            ];
            foreach ($tips as $t) {
                DB::table('team_tips')->insert(['category' => $t[0], 'title' => $t[1], 'body' => $t[2], 'created_by' => null, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('team_tip_votes');
        Schema::dropIfExists('team_tips');
        Schema::dropIfExists('team_documents');
        Schema::dropIfExists('team_folders');
        foreach (['team_space', 'team_space_manage'] as $key) {
            $id = DB::table('permissions')->where('key', $key)->value('id');
            if ($id) {
                DB::table('permission_user')->where('permission_id', $id)->delete();
                DB::table('permissions')->where('id', $id)->delete();
            }
        }
    }
}
