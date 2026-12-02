<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** « Message du jour » : bannière affichée en haut de l'accueil du portail, programmée par dates, ciblable par groupe de remise. */
class CreatePortalAnnouncements extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portal_announcements')) {
            Schema::create('portal_announcements', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('title', 120);
                $t->text('body')->nullable();
                $t->string('link_url', 255)->nullable();
                $t->string('link_label', 60)->nullable();
                $t->string('tone', 12)->default('info');          // info | important | alert | good
                $t->dateTime('starts_at')->nullable();
                $t->dateTime('ends_at')->nullable();
                $t->string('audience', 10)->default('all');        // all | groups
                $t->boolean('active')->default(true);
                $t->timestamps();
                $t->index(['active', 'starts_at', 'ends_at']);
            });
        }
        if (!Schema::hasTable('portal_announcement_groups')) {
            Schema::create('portal_announcement_groups', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('announcement_id');
                $t->unsignedBigInteger('discount_group_id');
                $t->unique(['announcement_id', 'discount_group_id'], 'pag_unique');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('portal_announcement_groups');
        Schema::dropIfExists('portal_announcements');
    }
}
