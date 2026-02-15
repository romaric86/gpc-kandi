<?php
/**
 * GPC-KANDI - Générateur de migrations
 * Place ce fichier à la RACINE du projet Laravel (gpc-kandi/)
 * Puis exécute : php generate_migrations.php
 */

$migrationsDir = __DIR__ . '/database/migrations';

$migrations = [

    // ============================================================
    // 1. NOUVELLE TABLE : exercices (doit exister avant les ALTER)
    // ============================================================
    '2026_02_15_200001_create_exercices_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercices', function (Blueprint $table) {
            $table->id();
            $table->year('annee')->unique();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('statut', ['ouvert', 'cloture'])->default('ouvert');
            $table->foreignId('cloture_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_cloture')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercices');
    }
};
PHP,

    // ============================================================
    // 2. NOUVELLES TABLES DE RÉFÉRENCE
    // ============================================================
    '2026_02_15_200002_create_fournisseurs_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->string('raison_sociale', 200);
            $table->string('telephone', 30)->nullable();
            $table->string('adresse', 255)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('ville', 100)->nullable();
            $table->enum('type', ['fournitures', 'carburant', 'services', 'mixte'])->default('fournitures');
            $table->text('observation')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
PHP,

    '2026_02_15_200003_create_familles_articles_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('familles_articles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('libelle', 100);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familles_articles');
    }
};
PHP,

    '2026_02_15_200004_create_parametres_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 100)->unique();
            $table->text('valeur')->nullable();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
PHP,

    // ============================================================
    // 3. ALTER TABLES EXISTANTES (ajout colonnes manquantes)
    // ============================================================
    '2026_02_15_200005_alter_services_table_add_columns.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('responsable', 150)->nullable()->after('code');
            $table->string('localisation', 255)->nullable()->after('responsable');
            $table->boolean('is_active')->default(true)->after('localisation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['responsable', 'localisation', 'is_active', 'created_at', 'updated_at']);
        });
    }
};
PHP,

    '2026_02_15_200006_alter_categories_table_add_columns.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Renommer prefixe_code en code et l'élargir
            $table->renameColumn('prefixe_code', 'code');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('code', 10)->unique()->change();
            // Renommer nom en libelle
            $table->renameColumn('nom', 'libelle');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('libelle', 100)->change();
            // Ajouter les nouvelles colonnes
            $table->enum('nature', ['materiel', 'immateriel', 'motorise'])->default('materiel')->after('libelle');
            $table->enum('type_compteur', ['km', 'heure', 'aucun'])->default('aucun')->after('nature');
            // Renommer duree_amortissement_ans
            $table->renameColumn('duree_amortissement_ans', 'duree_amortissement');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('duree_amortissement');
            $table->boolean('is_active')->default(true)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['nature', 'type_compteur', 'description', 'is_active']);
            $table->renameColumn('duree_amortissement', 'duree_amortissement_ans');
            $table->renameColumn('libelle', 'nom');
            $table->renameColumn('code', 'prefixe_code');
        });
    }
};
PHP,

    '2026_02_15_200007_add_fields_to_users_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('prenom', 100)->nullable()->after('name');
            $table->enum('role', [
                'admin',
                'gestionnaire_patrimoine',
                'gestionnaire_carburant',
                'magasinier',
                'operateur',
                'consultant'
            ])->default('operateur')->after('email');
            $table->foreignId('service_id')->nullable()->after('role')->constrained('services')->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('service_id');
            $table->string('photo_path', 255)->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['prenom', 'role', 'service_id', 'is_active', 'photo_path', 'last_login_at']);
        });
    }
};
PHP,

    '2026_02_15_200008_alter_biens_table_add_columns.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            // Renommer category_id en categorie_id pour cohérence FR
            $table->renameColumn('category_id', 'categorie_id');
        });

        Schema::table('biens', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->string('marque', 100)->nullable()->after('code_inventaire');
            $table->string('modele', 100)->nullable()->after('marque');
            $table->string('numero_serie', 100)->nullable()->after('modele');
            $table->string('cle_licence', 255)->nullable()->after('numero_serie');
            $table->unsignedInteger('duree_amortissement')->nullable()->after('valeur_acquisition');
            $table->date('date_expiration')->nullable()->after('duree_amortissement');
            $table->enum('mode_renouvellement', ['automatique', 'manuel', 'non_renouvelable'])->nullable()->after('date_expiration');
            $table->text('observation')->nullable()->after('mode_renouvellement');
            $table->foreignId('exercice_id')->nullable()->after('observation')->constrained('exercices')->nullOnDelete();
        });

        // Modifier l'enum etat pour inclure les états immatériels
        Schema::table('biens', function (Blueprint $table) {
            $table->string('etat', 20)->default('bon')->change();
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            $table->dropForeign(['exercice_id']);
            $table->dropColumn([
                'marque', 'modele', 'numero_serie', 'cle_licence',
                'duree_amortissement', 'date_expiration', 'mode_renouvellement',
                'observation', 'exercice_id'
            ]);
            $table->renameColumn('categorie_id', 'category_id');
        });
    }
};
PHP,

    '2026_02_15_200009_alter_mouvements_table_add_columns.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            $table->foreignId('service_source_id')->nullable()->after('bien_id')->constrained('services')->restrictOnDelete();
            $table->text('motif')->nullable()->after('observation');
            $table->foreignId('exercice_id')->nullable()->after('motif')->constrained('exercices')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            $table->dropForeign(['service_source_id']);
            $table->dropForeign(['exercice_id']);
            $table->dropColumn(['service_source_id', 'motif', 'exercice_id']);
        });
    }
};
PHP,

    // ============================================================
    // 4. TABLES DÉPENDANTES NIVEAU 1
    // ============================================================
    '2026_02_15_200010_create_personnel_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnel', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('fonction', 100)->nullable();
            $table->string('telephone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->boolean('is_conducteur')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['nom', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel');
    }
};
PHP,

    '2026_02_15_200011_create_articles_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('code_article', 30)->unique();
            $table->string('designation', 255);
            $table->foreignId('famille_id')->constrained('familles_articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('unite_mesure', 20)->default('piece');
            $table->unsignedInteger('stock_actuel')->default(0);
            $table->unsignedInteger('stock_minimum')->default(0);
            $table->unsignedInteger('stock_maximum')->nullable();
            $table->decimal('prix_unitaire_moyen', 12, 2)->default(0)->comment('CUMP');
            $table->string('emplacement', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('designation');
            $table->index('famille_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
PHP,

    // ============================================================
    // 5. TABLES DÉPENDANTES NIVEAU 2
    // ============================================================
    '2026_02_15_200012_create_pieces_jointes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pieces_jointes', function (Blueprint $table) {
            $table->id();
            $table->string('attachable_type');
            $table->unsignedBigInteger('attachable_id');
            $table->string('nom_fichier', 255);
            $table->string('chemin', 500);
            $table->enum('type_fichier', ['photo', 'facture', 'contrat', 'carte_grise', 'autre'])->default('photo');
            $table->unsignedInteger('taille')->comment('En octets');
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();

            $table->index(['attachable_type', 'attachable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pieces_jointes');
    }
};
PHP,

    '2026_02_15_200013_create_stock_carburants_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_carburants', function (Blueprint $table) {
            $table->id();
            $table->enum('type_carburant', ['essence', 'gasoil', 'huile_moteur']);
            $table->decimal('quantite_recue', 10, 2);
            $table->date('date_reception');
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->string('reference_bon', 50)->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_carburants');
    }
};
PHP,

    '2026_02_15_200014_create_dotations_carburant_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dotations_carburant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bien_id')->constrained('biens')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('quantite', 10, 2);
            $table->enum('type_carburant', ['essence', 'gasoil', 'huile_moteur']);
            $table->date('date_dotation');
            $table->unsignedInteger('kilometrage')->nullable()->comment('Pour VEH/MOTO');
            $table->unsignedInteger('compteur_horaire')->nullable()->comment('Pour GE/ENGIN');
            $table->decimal('heures_utilisation', 6, 2)->nullable()->comment('Estimation si pas de compteur');
            $table->foreignId('personnel_id')->constrained('personnel')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();

            $table->index(['bien_id', 'date_dotation']);
            $table->index('exercice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dotations_carburant');
    }
};
PHP,

    '2026_02_15_200015_create_audit_logs_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->string('model_type', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
PHP,

    '2026_02_15_200016_create_alertes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['patrimoine', 'carburant', 'magasin', 'licence', 'securite']);
            $table->string('message', 500);
            $table->enum('niveau', ['info', 'warning', 'urgent', 'critical'])->default('info');
            $table->boolean('is_read')->default(false);
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
PHP,

    // ============================================================
    // 6. MODULE MAGASIN
    // ============================================================
    '2026_02_15_200017_create_demandes_achat_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_achat', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->date('date_demande');
            $table->text('motif')->nullable();
            $table->foreignId('demandeur_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('statut', ['brouillon', 'soumise', 'approuvee', 'rejetee'])->default('brouillon');
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_achat');
    }
};
PHP,

    '2026_02_15_200018_create_demande_achat_lignes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_achat_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_achat_id')->constrained('demandes_achat')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite_demandee');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_achat_lignes');
    }
};
PHP,

    '2026_02_15_200019_create_bons_commande_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bons_commande', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('demande_achat_id')->nullable()->constrained('demandes_achat')->nullOnDelete();
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date_commande');
            $table->decimal('montant_estime', 15, 2)->default(0);
            $table->enum('statut', ['emis', 'livre', 'clos'])->default('emis');
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bons_commande');
    }
};
PHP,

    '2026_02_15_200020_create_entrees_stock_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrees_stock', function (Blueprint $table) {
            $table->id();
            $table->string('reference_bon', 30)->unique();
            $table->foreignId('bon_commande_id')->nullable()->constrained('bons_commande')->nullOnDelete();
            $table->date('date_reception');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('reference_livraison', 50)->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrees_stock');
    }
};
PHP,

    '2026_02_15_200021_create_entree_stock_lignes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entree_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entree_stock_id')->constrained('entrees_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite');
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->enum('etat_reception', ['conforme', 'partiel', 'non_conforme'])->default('conforme');
            $table->timestamps();

            $table->index(['entree_stock_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entree_stock_lignes');
    }
};
PHP,

    '2026_02_15_200022_create_sorties_stock_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sorties_stock', function (Blueprint $table) {
            $table->id();
            $table->string('reference_bon', 30)->unique();
            $table->date('date_sortie');
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('beneficiaire_id')->constrained('personnel')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('motif')->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();

            $table->index(['service_id', 'date_sortie']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sorties_stock');
    }
};
PHP,

    '2026_02_15_200023_create_sortie_stock_lignes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sortie_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sortie_stock_id')->constrained('sorties_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite_demandee');
            $table->unsignedInteger('quantite_accordee');
            $table->timestamps();

            $table->index(['sortie_stock_id', 'article_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortie_stock_lignes');
    }
};
PHP,

    '2026_02_15_200024_create_retours_stock_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retours_stock', function (Blueprint $table) {
            $table->id();
            $table->string('reference_bon', 30)->unique();
            $table->foreignId('sortie_stock_id')->constrained('sorties_stock')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date_retour');
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('motif', ['excedent', 'erreur', 'annulation'])->default('excedent');
            $table->text('observation')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retours_stock');
    }
};
PHP,

    '2026_02_15_200025_create_retour_stock_lignes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retour_stock_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('retour_stock_id')->constrained('retours_stock')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('quantite');
            $table->enum('etat_article', ['neuf', 'utilisable', 'deteriore'])->default('neuf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retour_stock_lignes');
    }
};
PHP,

    '2026_02_15_200026_create_inventaires_magasin_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaires_magasin', function (Blueprint $table) {
            $table->id();
            $table->date('date_inventaire');
            $table->string('reference_pv', 30)->nullable();
            $table->text('observation')->nullable();
            $table->enum('statut', ['en_cours', 'valide'])->default('en_cours');
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('exercice_id')->nullable()->constrained('exercices')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaires_magasin');
    }
};
PHP,

    '2026_02_15_200027_create_inventaire_lignes_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaire_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventaire_id')->constrained('inventaires_magasin')->cascadeOnDelete();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('stock_theorique');
            $table->unsignedInteger('stock_physique');
            $table->integer('ecart');
            $table->text('justificatif')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaire_lignes');
    }
};
PHP,

];

// ============================================================
// GÉNÉRATION DES FICHIERS
// ============================================================

echo "\n=== GPC-KANDI : Générateur de migrations ===\n\n";

$created = 0;
$skipped = 0;

foreach ($migrations as $filename => $content) {
    $filepath = $migrationsDir . '/' . $filename;

    if (file_exists($filepath)) {
        echo "  [SKIP] $filename (existe déjà)\n";
        $skipped++;
    } else {
        file_put_contents($filepath, $content);
        echo "  [OK]   $filename\n";
        $created++;
    }
}

echo "\n--- Résultat ---\n";
echo "  Créés  : $created\n";
echo "  Ignorés: $skipped\n";
echo "\nMaintenant, exécute : php artisan migrate\n\n";
