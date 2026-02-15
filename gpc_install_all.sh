#!/bin/bash
# ============================================================
#  GPC-KANDI - SCRIPT COMPLET D'INSTALLATION
#  Copier-coller ce script dans Git Bash depuis gpc-kandi/
#  Date: 15 février 2026
# ============================================================

echo "🚀 Début de l'installation GPC-KANDI Models + Enums + Seeders"

# Vérification
if [ ! -f "artisan" ]; then
    echo "❌ Lancez ce script depuis le dossier racine du projet Laravel!"
    exit 1
fi

# Créer les dossiers
mkdir -p app/Enums app/Observers

echo "📁 Dossiers créés"
echo ""
echo "═══════════════════════════════════════"
echo "  ÉTAPE 1: ENUMS (18 fichiers)"
echo "═══════════════════════════════════════"


cat > app/Enums/EtatArticleRetourEnum.php << 'EOF'
<?php

namespace App\Enums;

enum EtatArticleRetourEnum: string
{
    case NEUF = 'neuf';
    case UTILISABLE = 'utilisable';
    case DETERIORE = 'deteriore';

    public function label(): string
    {
        return match ($this) {
            self::NEUF => 'Neuf',
            self::UTILISABLE => 'Utilisable',
            self::DETERIORE => 'Détérioré',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NEUF => 'success',
            self::UTILISABLE => 'warning',
            self::DETERIORE => 'danger',
        };
    }
}

EOF
echo '  ✅ EtatArticleRetourEnum.php'

cat > app/Enums/EtatBienEnum.php << 'EOF'
<?php

namespace App\Enums;

enum EtatBienEnum: string
{
    case BON = 'bon';
    case MOYEN = 'moyen';
    case MAUVAIS = 'mauvais';
    case REFORME = 'reforme';

    public function label(): string
    {
        return match ($this) {
            self::BON => 'Bon',
            self::MOYEN => 'Moyen',
            self::MAUVAIS => 'Mauvais',
            self::REFORME => 'Réformé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BON => 'success',
            self::MOYEN => 'warning',
            self::MAUVAIS => 'danger',
            self::REFORME => 'gray',
        };
    }
}

EOF
echo '  ✅ EtatBienEnum.php'

cat > app/Enums/EtatImmatEnum.php << 'EOF'
<?php

namespace App\Enums;

enum EtatImmatEnum: string
{
    case ACTIF = 'actif';
    case EXPIRE = 'expire';
    case RESILIE = 'resilie';

    public function label(): string
    {
        return match ($this) {
            self::ACTIF => 'Actif',
            self::EXPIRE => 'Expiré',
            self::RESILIE => 'Résilié',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ACTIF => 'success',
            self::EXPIRE => 'danger',
            self::RESILIE => 'gray',
        };
    }
}

EOF
echo '  ✅ EtatImmatEnum.php'

cat > app/Enums/EtatReceptionEnum.php << 'EOF'
<?php

namespace App\Enums;

enum EtatReceptionEnum: string
{
    case CONFORME = 'conforme';
    case PARTIEL = 'partiel';
    case NON_CONFORME = 'non_conforme';

    public function label(): string
    {
        return match ($this) {
            self::CONFORME => 'Conforme',
            self::PARTIEL => 'Partiellement conforme',
            self::NON_CONFORME => 'Non conforme',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CONFORME => 'success',
            self::PARTIEL => 'warning',
            self::NON_CONFORME => 'danger',
        };
    }
}

EOF
echo '  ✅ EtatReceptionEnum.php'

cat > app/Enums/ModeRenouvellementEnum.php << 'EOF'
<?php

namespace App\Enums;

enum ModeRenouvellementEnum: string
{
    case AUTOMATIQUE = 'automatique';
    case MANUEL = 'manuel';
    case NON_RENOUVELABLE = 'non_renouvelable';

    public function label(): string
    {
        return match ($this) {
            self::AUTOMATIQUE => 'Automatique',
            self::MANUEL => 'Manuel',
            self::NON_RENOUVELABLE => 'Non renouvelable',
        };
    }
}

EOF
echo '  ✅ ModeRenouvellementEnum.php'

cat > app/Enums/MotifRetourEnum.php << 'EOF'
<?php

namespace App\Enums;

enum MotifRetourEnum: string
{
    case EXCEDENT = 'excedent';
    case ERREUR = 'erreur';
    case ANNULATION = 'annulation';

    public function label(): string
    {
        return match ($this) {
            self::EXCEDENT => 'Excédent',
            self::ERREUR => 'Erreur',
            self::ANNULATION => 'Annulation de besoin',
        };
    }
}

EOF
echo '  ✅ MotifRetourEnum.php'

cat > app/Enums/NatureEnum.php << 'EOF'
<?php

namespace App\Enums;

enum NatureEnum: string
{
    case MATERIEL = 'materiel';
    case IMMATERIEL = 'immateriel';
    case MOTORISE = 'motorise';

    public function label(): string
    {
        return match ($this) {
            self::MATERIEL => 'Matériel',
            self::IMMATERIEL => 'Immatériel',
            self::MOTORISE => 'Motorisé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::MATERIEL => 'info',
            self::IMMATERIEL => 'warning',
            self::MOTORISE => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::MATERIEL => 'heroicon-o-cube',
            self::IMMATERIEL => 'heroicon-o-document-text',
            self::MOTORISE => 'heroicon-o-truck',
        };
    }
}

EOF
echo '  ✅ NatureEnum.php'

cat > app/Enums/NiveauAlerteEnum.php << 'EOF'
<?php

namespace App\Enums;

enum NiveauAlerteEnum: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case URGENT = 'urgent';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Information',
            self::WARNING => 'Avertissement',
            self::URGENT => 'Urgent',
            self::CRITICAL => 'Critique',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::INFO => 'info',
            self::WARNING => 'warning',
            self::URGENT => 'danger',
            self::CRITICAL => 'danger',
        };
    }
}

EOF
echo '  ✅ NiveauAlerteEnum.php'

cat > app/Enums/RoleEnum.php << 'EOF'
<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'admin';
    case GESTIONNAIRE_PATRIMOINE = 'gestionnaire_patrimoine';
    case GESTIONNAIRE_CARBURANT = 'gestionnaire_carburant';
    case MAGASINIER = 'magasinier';
    case OPERATEUR = 'operateur';
    case CONSULTANT = 'consultant';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrateur',
            self::GESTIONNAIRE_PATRIMOINE => 'Gestionnaire Patrimoine',
            self::GESTIONNAIRE_CARBURANT => 'Gestionnaire Carburant',
            self::MAGASINIER => 'Magasinier',
            self::OPERATEUR => 'Opérateur',
            self::CONSULTANT => 'Consultant',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::GESTIONNAIRE_PATRIMOINE => 'success',
            self::GESTIONNAIRE_CARBURANT => 'warning',
            self::MAGASINIER => 'info',
            self::OPERATEUR => 'gray',
            self::CONSULTANT => 'primary',
        };
    }
}

EOF
echo '  ✅ RoleEnum.php'

cat > app/Enums/StatutBonCommandeEnum.php << 'EOF'
<?php

namespace App\Enums;

enum StatutBonCommandeEnum: string
{
    case EMIS = 'emis';
    case LIVRE = 'livre';
    case CLOS = 'clos';

    public function label(): string
    {
        return match ($this) {
            self::EMIS => 'Émis',
            self::LIVRE => 'Livré',
            self::CLOS => 'Clos',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EMIS => 'warning',
            self::LIVRE => 'success',
            self::CLOS => 'gray',
        };
    }
}

EOF
echo '  ✅ StatutBonCommandeEnum.php'

cat > app/Enums/StatutDemandeEnum.php << 'EOF'
<?php

namespace App\Enums;

enum StatutDemandeEnum: string
{
    case BROUILLON = 'brouillon';
    case SOUMISE = 'soumise';
    case APPROUVEE = 'approuvee';
    case REJETEE = 'rejetee';

    public function label(): string
    {
        return match ($this) {
            self::BROUILLON => 'Brouillon',
            self::SOUMISE => 'Soumise',
            self::APPROUVEE => 'Approuvée',
            self::REJETEE => 'Rejetée',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BROUILLON => 'gray',
            self::SOUMISE => 'warning',
            self::APPROUVEE => 'success',
            self::REJETEE => 'danger',
        };
    }
}

EOF
echo '  ✅ StatutDemandeEnum.php'

cat > app/Enums/StatutExerciceEnum.php << 'EOF'
<?php

namespace App\Enums;

enum StatutExerciceEnum: string
{
    case OUVERT = 'ouvert';
    case CLOTURE = 'cloture';

    public function label(): string
    {
        return match ($this) {
            self::OUVERT => 'Ouvert',
            self::CLOTURE => 'Clôturé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OUVERT => 'success',
            self::CLOTURE => 'gray',
        };
    }
}

EOF
echo '  ✅ StatutExerciceEnum.php'

cat > app/Enums/StatutInventaireEnum.php << 'EOF'
<?php

namespace App\Enums;

enum StatutInventaireEnum: string
{
    case EN_COURS = 'en_cours';
    case VALIDE = 'valide';

    public function label(): string
    {
        return match ($this) {
            self::EN_COURS => 'En cours',
            self::VALIDE => 'Validé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EN_COURS => 'warning',
            self::VALIDE => 'success',
        };
    }
}

EOF
echo '  ✅ StatutInventaireEnum.php'

cat > app/Enums/TypeAlerteEnum.php << 'EOF'
<?php

namespace App\Enums;

enum TypeAlerteEnum: string
{
    case PATRIMOINE = 'patrimoine';
    case CARBURANT = 'carburant';
    case MAGASIN = 'magasin';
    case LICENCE = 'licence';
    case SECURITE = 'securite';

    public function label(): string
    {
        return match ($this) {
            self::PATRIMOINE => 'Patrimoine',
            self::CARBURANT => 'Carburant',
            self::MAGASIN => 'Magasin',
            self::LICENCE => 'Licence',
            self::SECURITE => 'Sécurité',
        };
    }
}

EOF
echo '  ✅ TypeAlerteEnum.php'

cat > app/Enums/TypeCarburantEnum.php << 'EOF'
<?php

namespace App\Enums;

enum TypeCarburantEnum: string
{
    case ESSENCE = 'essence';
    case GASOIL = 'gasoil';
    case HUILE_MOTEUR = 'huile_moteur';

    public function label(): string
    {
        return match ($this) {
            self::ESSENCE => 'Essence',
            self::GASOIL => 'Gasoil',
            self::HUILE_MOTEUR => 'Huile moteur',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ESSENCE => 'warning',
            self::GASOIL => 'info',
            self::HUILE_MOTEUR => 'gray',
        };
    }
}

EOF
echo '  ✅ TypeCarburantEnum.php'

cat > app/Enums/TypeCompteurEnum.php << 'EOF'
<?php

namespace App\Enums;

enum TypeCompteurEnum: string
{
    case KM = 'km';
    case HEURE = 'heure';
    case AUCUN = 'aucun';

    public function label(): string
    {
        return match ($this) {
            self::KM => 'Kilomètres',
            self::HEURE => 'Heures',
            self::AUCUN => 'Aucun',
        };
    }
}

EOF
echo '  ✅ TypeCompteurEnum.php'

cat > app/Enums/TypeFournisseurEnum.php << 'EOF'
<?php

namespace App\Enums;

enum TypeFournisseurEnum: string
{
    case FOURNITURES = 'fournitures';
    case CARBURANT = 'carburant';
    case SERVICES = 'services';
    case MIXTE = 'mixte';

    public function label(): string
    {
        return match ($this) {
            self::FOURNITURES => 'Fournitures',
            self::CARBURANT => 'Carburant',
            self::SERVICES => 'Services',
            self::MIXTE => 'Mixte',
        };
    }
}

EOF
echo '  ✅ TypeFournisseurEnum.php'

cat > app/Enums/TypePieceJointeEnum.php << 'EOF'
<?php

namespace App\Enums;

enum TypePieceJointeEnum: string
{
    case PHOTO = 'photo';
    case FACTURE = 'facture';
    case CONTRAT = 'contrat';
    case CARTE_GRISE = 'carte_grise';
    case AUTRE = 'autre';

    public function label(): string
    {
        return match ($this) {
            self::PHOTO => 'Photo',
            self::FACTURE => 'Facture',
            self::CONTRAT => 'Contrat',
            self::CARTE_GRISE => 'Carte grise',
            self::AUTRE => 'Autre',
        };
    }
}

EOF
echo '  ✅ TypePieceJointeEnum.php'

echo ""
echo "═══════════════════════════════════════"
echo "  ÉTAPE 2: MODELS (27 fichiers)"
echo "═══════════════════════════════════════"


cat > app/Models/Alerte.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\NiveauAlerteEnum;
use App\Enums\TypeAlerteEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'message', 'niveau', 'is_read', 'data',
    ];

    protected $casts = [
        'type' => TypeAlerteEnum::class,
        'niveau' => NiveauAlerteEnum::class,
        'is_read' => 'boolean',
        'data' => 'json',
    ];

    // ── Scopes ──
    public function scopeNonLue($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeParType($query, TypeAlerteEnum $type)
    {
        return $query->where('type', $type);
    }

    public function scopeCritique($query)
    {
        return $query->whereIn('niveau', [NiveauAlerteEnum::URGENT, NiveauAlerteEnum::CRITICAL]);
    }

    // ── Helper ──
    public static function creer(
        TypeAlerteEnum $type,
        string $message,
        NiveauAlerteEnum $niveau = NiveauAlerteEnum::INFO,
        ?array $data = null
    ): static {
        return static::create([
            'type' => $type,
            'message' => $message,
            'niveau' => $niveau,
            'data' => $data,
        ]);
    }
}

EOF
echo '  ✅ Alerte.php'

cat > app/Models/Article.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_article', 'designation', 'famille_id', 'unite_mesure',
        'stock_actuel', 'stock_minimum', 'stock_maximum',
        'prix_unitaire_moyen', 'emplacement', 'description',
        'photo_path', 'is_active',
    ];

    protected $casts = [
        'stock_actuel' => 'decimal:2',
        'stock_minimum' => 'decimal:2',
        'stock_maximum' => 'decimal:2',
        'prix_unitaire_moyen' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function famille(): BelongsTo
    {
        return $this->belongsTo(FamilleArticle::class, 'famille_id');
    }

    public function entreeStockLignes(): HasMany
    {
        return $this->hasMany(EntreeStockLigne::class);
    }

    public function sortieStockLignes(): HasMany
    {
        return $this->hasMany(SortieStockLigne::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEnAlerte($query)
    {
        return $query->where('is_active', true)
            ->whereColumn('stock_actuel', '<=', 'stock_minimum');
    }

    public function scopeEnRupture($query)
    {
        return $query->where('is_active', true)
            ->where('stock_actuel', '<=', 0);
    }

    // ── Helpers ──
    public function getStatutStockAttribute(): string
    {
        if ($this->stock_actuel <= 0) return 'rupture';
        if ($this->stock_actuel <= $this->stock_minimum) return 'critique';
        if ($this->stock_actuel <= ($this->stock_minimum * 2)) return 'bas';
        if ($this->stock_maximum && $this->stock_actuel > $this->stock_maximum) return 'surstockage';
        return 'ok';
    }

    public function getStatutStockColorAttribute(): string
    {
        return match ($this->statut_stock) {
            'rupture' => 'danger',
            'critique' => 'danger',
            'bas' => 'warning',
            'surstockage' => 'info',
            default => 'success',
        };
    }

    public function getValeurStockAttribute(): float
    {
        return $this->stock_actuel * $this->prix_unitaire_moyen;
    }

    /**
     * Recalculer le CUMP après une entrée en stock
     */
    public function recalculerCUMP(float $quantiteEntree, float $prixUnitaire): void
    {
        $ancienneValeur = $this->stock_actuel * $this->prix_unitaire_moyen;
        $nouvelleValeur = $quantiteEntree * $prixUnitaire;
        $nouveauStock = $this->stock_actuel + $quantiteEntree;

        $this->prix_unitaire_moyen = $nouveauStock > 0
            ? ($ancienneValeur + $nouvelleValeur) / $nouveauStock
            : $prixUnitaire;

        $this->stock_actuel = $nouveauStock;
        $this->save();
    }

    /**
     * Générer le code article automatiquement
     */
    public static function genererCodeArticle(FamilleArticle $famille): string
    {
        $prefix = "FOUR-{$famille->code}-";

        $dernier = static::where('code_article', 'like', $prefix . '%')
            ->orderByDesc('code_article')
            ->value('code_article');

        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;

        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ Article.php'

cat > app/Models/AuditLog.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_id',
        'old_values', 'new_values', 'ip_address',
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo('model');
    }

    // ── Scopes ──
    public function scopeParUtilisateur($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeParAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeParModule($query, string $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    // ── Helper pour enregistrer un audit ──
    public static function enregistrer(
        string $action,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): static {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
        ]);
    }
}

EOF
echo '  ✅ AuditLog.php'

cat > app/Models/Bien.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\EtatBienEnum;
use App\Enums\EtatImmatEnum;
use App\Enums\ModeRenouvellementEnum;
use App\Enums\NatureEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bien extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code_inventaire',
        'designation',
        'categorie_id',
        'service_id',
        'marque',
        'modele',
        'numero_serie',
        'date_acquisition',
        'valeur_acquisition',
        'duree_amortissement',
        'etat',
        'date_expiration',
        'mode_renouvellement',
        'cle_licence',
        'observation',
        'exercice_id',
    ];

    protected $casts = [
        'date_acquisition' => 'date',
        'date_expiration' => 'date',
        'valeur_acquisition' => 'decimal:2',
        'duree_amortissement' => 'integer',
        'mode_renouvellement' => ModeRenouvellementEnum::class,
    ];

    // ── Relations ──
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementBien::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function piecesJointes(): MorphMany
    {
        return $this->morphMany(PieceJointe::class, 'attachable');
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->whereNotIn('etat', ['reforme', 'resilie']);
    }

    public function scopeMotorise($query)
    {
        return $query->whereHas('categorie', fn ($q) => $q->where('nature', NatureEnum::MOTORISE));
    }

    public function scopeImmat($query)
    {
        return $query->whereHas('categorie', fn ($q) => $q->where('nature', NatureEnum::IMMATERIEL));
    }

    public function scopeParService($query, int $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    // ── Accessors ──
    public function getVncAttribute(): float
    {
        if (!$this->valeur_acquisition || !$this->duree_amortissement || !$this->date_acquisition) {
            return (float) ($this->valeur_acquisition ?? 0);
        }

        $annees = now()->diffInYears($this->date_acquisition);
        $amortAnnuel = $this->valeur_acquisition / $this->duree_amortissement;
        $amortCumule = min($amortAnnuel * $annees, $this->valeur_acquisition);

        return max(0, $this->valeur_acquisition - $amortCumule);
    }

    public function getAmortissementCumuleAttribute(): float
    {
        return (float) $this->valeur_acquisition - $this->vnc;
    }

    public function getAmortissementAnnuelAttribute(): float
    {
        if (!$this->valeur_acquisition || !$this->duree_amortissement) {
            return 0;
        }
        return $this->valeur_acquisition / $this->duree_amortissement;
    }

    public function getNatureAttribute(): ?NatureEnum
    {
        return $this->categorie?->nature;
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (!$this->date_expiration) {
            return false;
        }
        return $this->date_expiration->isBetween(now(), now()->addDays(30));
    }

    // ── Helpers ──
    public function isMotorise(): bool
    {
        return $this->categorie?->isMotorise() ?? false;
    }

    public function isImmat(): bool
    {
        return $this->categorie?->isImmat() ?? false;
    }

    public function getEtatLabel(): string
    {
        if ($this->isImmat()) {
            $enum = EtatImmatEnum::tryFrom($this->etat);
            return $enum?->label() ?? $this->etat;
        }
        $enum = EtatBienEnum::tryFrom($this->etat);
        return $enum?->label() ?? $this->etat;
    }

    public function getEtatColor(): string
    {
        if ($this->isImmat()) {
            $enum = EtatImmatEnum::tryFrom($this->etat);
            return $enum?->color() ?? 'gray';
        }
        $enum = EtatBienEnum::tryFrom($this->etat);
        return $enum?->color() ?? 'gray';
    }

    /**
     * Générer le code inventaire automatiquement
     * Format: KND-[ANNÉE]-[CAT]-[NUMÉRO]
     */
    public static function genererCodeInventaire(Categorie $categorie, ?int $annee = null): string
    {
        $annee = $annee ?? now()->year;
        $prefix = "KND-{$annee}-{$categorie->code}-";

        $dernierNum = static::where('code_inventaire', 'like', $prefix . '%')
            ->withTrashed()
            ->orderByDesc('code_inventaire')
            ->value('code_inventaire');

        if ($dernierNum) {
            $num = (int) substr($dernierNum, strlen($prefix)) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ Bien.php'

cat > app/Models/BonCommande.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\StatutBonCommandeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BonCommande extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'demande_achat_id', 'fournisseur_id',
        'date_commande', 'montant_estime', 'statut',
        'observation', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'date_commande' => 'date',
        'montant_estime' => 'decimal:2',
        'statut' => StatutBonCommandeEnum::class,
    ];

    public function demandeAchat(): BelongsTo
    {
        return $this->belongsTo(DemandeAchat::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'BC-' . now()->format('Y') . '-';
        $dernier = static::where('reference', 'like', $prefix . '%')
            ->orderByDesc('reference')->value('reference');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ BonCommande.php'

cat > app/Models/Categorie.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\NatureEnum;
use App\Enums\TypeCompteurEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'libelle',
        'nature',
        'type_compteur',
        'duree_amortissement',
        'description',
        'is_active',
    ];

    protected $casts = [
        'nature' => NatureEnum::class,
        'type_compteur' => TypeCompteurEnum::class,
        'is_active' => 'boolean',
        'duree_amortissement' => 'integer',
    ];

    // ── Relations ──
    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMotorise($query)
    {
        return $query->where('nature', NatureEnum::MOTORISE);
    }

    public function scopeImmat($query)
    {
        return $query->where('nature', NatureEnum::IMMATERIEL);
    }

    // ── Helpers ──
    public function isMotorise(): bool
    {
        return $this->nature === NatureEnum::MOTORISE;
    }

    public function isImmat(): bool
    {
        return $this->nature === NatureEnum::IMMATERIEL;
    }

    public function isMateriel(): bool
    {
        return $this->nature === NatureEnum::MATERIEL;
    }
}

EOF
echo '  ✅ Categorie.php'

cat > app/Models/DemandeAchat.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\StatutDemandeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DemandeAchat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'date_demande', 'motif', 'demandeur_id',
        'statut', 'validateur_id', 'date_validation',
        'observation', 'exercice_id',
    ];

    protected $casts = [
        'date_demande' => 'date',
        'date_validation' => 'datetime',
        'statut' => StatutDemandeEnum::class,
    ];

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(DemandeAchatLigne::class);
    }

    public function bonCommande(): HasOne
    {
        return $this->hasOne(BonCommande::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'DA-' . now()->format('Y') . '-';
        $dernier = static::where('reference', 'like', $prefix . '%')
            ->orderByDesc('reference')->value('reference');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ DemandeAchat.php'

cat > app/Models/DemandeAchatLigne.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeAchatLigne extends Model
{
    use HasFactory;

    protected $fillable = ['demande_achat_id', 'article_id', 'quantite_demandee'];

    protected $casts = ['quantite_demandee' => 'decimal:2'];

    public function demandeAchat(): BelongsTo
    {
        return $this->belongsTo(DemandeAchat::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}

EOF
echo '  ✅ DemandeAchatLigne.php'

cat > app/Models/DotationCarburant.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\TypeCarburantEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DotationCarburant extends Model
{
    use HasFactory;

    protected $fillable = [
        'bien_id', 'quantite', 'type_carburant', 'date_dotation',
        'kilometrage', 'compteur_horaire', 'heures_utilisation',
        'personnel_id', 'observation', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'type_carburant' => TypeCarburantEnum::class,
        'quantite' => 'decimal:2',
        'date_dotation' => 'date',
        'kilometrage' => 'decimal:2',
        'compteur_horaire' => 'decimal:2',
        'heures_utilisation' => 'decimal:2',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    /**
     * Consommation moyenne d'un engin (L/100km ou L/h)
     */
    public static function consommationMoyenne(int $bienId): ?float
    {
        $dotations = static::where('bien_id', $bienId)
            ->orderBy('date_dotation')
            ->get();

        if ($dotations->count() < 2) return null;

        $bien = Bien::with('categorie')->find($bienId);
        if (!$bien) return null;

        $typeCompteur = $bien->categorie->type_compteur?->value;

        if ($typeCompteur === 'km') {
            $kmDebut = $dotations->first()->kilometrage;
            $kmFin = $dotations->last()->kilometrage;
            $totalLitres = $dotations->sum('quantite') - $dotations->first()->quantite;
            $kmParcourus = $kmFin - $kmDebut;
            if ($kmParcourus <= 0) return null;
            return round(($totalLitres / $kmParcourus) * 100, 2);
        }

        if ($typeCompteur === 'heure') {
            $totalHeures = $dotations->sum('heures_utilisation') ?: ($dotations->last()->compteur_horaire - $dotations->first()->compteur_horaire);
            $totalLitres = $dotations->sum('quantite');
            if ($totalHeures <= 0) return null;
            return round($totalLitres / $totalHeures, 2);
        }

        return null;
    }
}

EOF
echo '  ✅ DotationCarburant.php'

cat > app/Models/EntreeStock.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntreeStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'bon_commande_id', 'date_reception',
        'fournisseur_id', 'reference_livraison', 'observation',
        'user_id', 'exercice_id',
    ];

    protected $casts = ['date_reception' => 'date'];

    public function bonCommande(): BelongsTo
    {
        return $this->belongsTo(BonCommande::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(EntreeStockLigne::class);
    }

    public function getMontantTotalAttribute(): float
    {
        return $this->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire);
    }

    public static function genererReference(): string
    {
        $prefix = 'BR-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ EntreeStock.php'

cat > app/Models/EntreeStockLigne.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\EtatReceptionEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntreeStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'entree_stock_id', 'article_id', 'quantite',
        'prix_unitaire', 'etat_reception',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'etat_reception' => EtatReceptionEnum::class,
    ];

    public function entreeStock(): BelongsTo
    {
        return $this->belongsTo(EntreeStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function getMontantAttribute(): float
    {
        return $this->quantite * $this->prix_unitaire;
    }
}

EOF
echo '  ✅ EntreeStockLigne.php'

cat > app/Models/Exercice.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\StatutExerciceEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercice extends Model
{
    use HasFactory;

    protected $fillable = [
        'annee',
        'date_debut',
        'date_fin',
        'statut',
        'cloture_par',
        'date_cloture',
    ];

    protected $casts = [
        'annee' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_cloture' => 'datetime',
        'statut' => StatutExerciceEnum::class,
    ];

    // ── Relations ──
    public function cloturePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }

    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function stockCarburants(): HasMany
    {
        return $this->hasMany(StockCarburant::class);
    }

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class);
    }

    // ── Scopes ──
    public function scopeOuvert($query)
    {
        return $query->where('statut', StatutExerciceEnum::OUVERT);
    }

    public function scopeEnCours($query)
    {
        return $query->ouvert()->latest('annee');
    }

    // ── Helpers ──
    public function isOuvert(): bool
    {
        return $this->statut === StatutExerciceEnum::OUVERT;
    }
}

EOF
echo '  ✅ Exercice.php'

cat > app/Models/FamilleArticle.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilleArticle extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'libelle', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'famille_id');
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}

EOF
echo '  ✅ FamilleArticle.php'

cat > app/Models/Fournisseur.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\TypeFournisseurEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'raison_sociale',
        'telephone',
        'adresse',
        'email',
        'ville',
        'type',
        'observation',
        'is_active',
    ];

    protected $casts = [
        'type' => TypeFournisseurEnum::class,
        'is_active' => 'boolean',
    ];

    // ── Relations ──
    public function stockCarburants(): HasMany
    {
        return $this->hasMany(StockCarburant::class);
    }

    public function entreesStock(): HasMany
    {
        return $this->hasMany(EntreeStock::class);
    }

    public function bonsCommande(): HasMany
    {
        return $this->hasMany(BonCommande::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCarburant($query)
    {
        return $query->whereIn('type', [TypeFournisseurEnum::CARBURANT, TypeFournisseurEnum::MIXTE]);
    }

    public function scopeFournitures($query)
    {
        return $query->whereIn('type', [TypeFournisseurEnum::FOURNITURES, TypeFournisseurEnum::MIXTE]);
    }
}

EOF
echo '  ✅ Fournisseur.php'

cat > app/Models/InventaireLigne.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventaireLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventaire_id', 'article_id', 'stock_theorique',
        'stock_physique', 'ecart', 'justificatif',
    ];

    protected $casts = [
        'stock_theorique' => 'decimal:2',
        'stock_physique' => 'decimal:2',
        'ecart' => 'decimal:2',
    ];

    public function inventaire(): BelongsTo
    {
        return $this->belongsTo(InventaireMagasin::class, 'inventaire_id');
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    protected static function booted(): void
    {
        static::creating(function (InventaireLigne $ligne) {
            $ligne->ecart = $ligne->stock_physique - $ligne->stock_theorique;
        });
    }
}

EOF
echo '  ✅ InventaireLigne.php'

cat > app/Models/InventaireMagasin.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\StatutInventaireEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventaireMagasin extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_inventaire', 'reference_pv', 'observation',
        'statut', 'user_id', 'validateur_id', 'exercice_id',
    ];

    protected $casts = [
        'date_inventaire' => 'date',
        'statut' => StatutInventaireEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(InventaireLigne::class, 'inventaire_id');
    }

    public function getTotalEcartsAttribute(): float
    {
        return $this->lignes->sum('ecart');
    }

    public function getNbEcartsAttribute(): int
    {
        return $this->lignes->where('ecart', '!=', 0)->count();
    }
}

EOF
echo '  ✅ InventaireMagasin.php'

cat > app/Models/MouvementBien.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementBien extends Model
{
    use HasFactory;

    protected $table = 'mouvements';

    protected $fillable = [
        'bien_id', 'service_source_id', 'service_dest_id',
        'date_mouvement', 'motif', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'date_mouvement' => 'date',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function serviceSource(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_source_id');
    }

    public function serviceDest(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_dest_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }
}

EOF
echo '  ✅ MouvementBien.php'

cat > app/Models/Parametre.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    use HasFactory;

    protected $fillable = ['cle', 'valeur', 'description'];

    /**
     * Récupérer la valeur d'un paramètre par sa clé
     */
    public static function val(string $cle, mixed $default = null): mixed
    {
        return static::where('cle', $cle)->value('valeur') ?? $default;
    }

    /**
     * Définir la valeur d'un paramètre
     */
    public static function set(string $cle, mixed $valeur, ?string $description = null): void
    {
        static::updateOrCreate(
            ['cle' => $cle],
            array_filter([
                'valeur' => (string) $valeur,
                'description' => $description,
            ])
        );
    }
}

EOF
echo '  ✅ Parametre.php'

cat > app/Models/Personnel.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personnel extends Model
{
    use HasFactory;

    protected $table = 'personnel';

    protected $fillable = [
        'nom', 'prenom', 'service_id', 'fonction',
        'telephone', 'email', 'is_conducteur', 'is_active',
    ];

    protected $casts = [
        'is_conducteur' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function dotationsCarburant(): HasMany
    {
        return $this->hasMany(DotationCarburant::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class, 'beneficiaire_id');
    }

    public function getNameAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeConducteur($query)
    {
        return $query->where('is_conducteur', true);
    }
}

EOF
echo '  ✅ Personnel.php'

cat > app/Models/PieceJointe.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\TypePieceJointeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PieceJointe extends Model
{
    use HasFactory;

    protected $fillable = [
        'attachable_type', 'attachable_id', 'nom_fichier',
        'chemin', 'type_fichier', 'taille', 'user_id',
    ];

    protected $casts = [
        'type_fichier' => TypePieceJointeEnum::class,
        'taille' => 'integer',
    ];

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTailleFormatteeAttribute(): string
    {
        $bytes = $this->taille;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' Mo';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' Ko';
        return $bytes . ' o';
    }
}

EOF
echo '  ✅ PieceJointe.php'

cat > app/Models/RetourStock.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\MotifRetourEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RetourStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'sortie_stock_id', 'date_retour',
        'service_id', 'motif', 'observation', 'user_id',
    ];

    protected $casts = [
        'date_retour' => 'date',
        'motif' => MotifRetourEnum::class,
    ];

    public function sortieStock(): BelongsTo
    {
        return $this->belongsTo(SortieStock::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(RetourStockLigne::class);
    }

    public static function genererReference(): string
    {
        $prefix = 'BRT-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ RetourStock.php'

cat > app/Models/RetourStockLigne.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\EtatArticleRetourEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RetourStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'retour_stock_id', 'article_id', 'quantite', 'etat_article',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'etat_article' => EtatArticleRetourEnum::class,
    ];

    public function retourStock(): BelongsTo
    {
        return $this->belongsTo(RetourStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function isReintegrableAttribute(): bool
    {
        return in_array($this->etat_article, [
            EtatArticleRetourEnum::NEUF,
            EtatArticleRetourEnum::UTILISABLE,
        ]);
    }
}

EOF
echo '  ✅ RetourStockLigne.php'

cat > app/Models/Service.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'responsable',
        'localisation',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Relations ──
    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class);
    }

    public function personnel(): HasMany
    {
        return $this->hasMany(Personnel::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function sortiesStock(): HasMany
    {
        return $this->hasMany(SortieStock::class);
    }

    // ── Scopes ──
    public function scopeActif($query)
    {
        return $query->where('is_active', true);
    }
}

EOF
echo '  ✅ Service.php'

cat > app/Models/SortieStock.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SortieStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_bon', 'date_sortie', 'service_id',
        'beneficiaire_id', 'motif', 'observation',
        'user_id', 'exercice_id',
    ];

    protected $casts = ['date_sortie' => 'date'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function beneficiaire(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'beneficiaire_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(SortieStockLigne::class);
    }

    public function retours(): HasMany
    {
        return $this->hasMany(RetourStock::class);
    }

    public function getMontantTotalAttribute(): float
    {
        return $this->lignes->sum(function ($l) {
            return $l->quantite_accordee * ($l->article->prix_unitaire_moyen ?? 0);
        });
    }

    public static function genererReference(): string
    {
        $prefix = 'BS-' . now()->format('Y') . '-';
        $dernier = static::where('reference_bon', 'like', $prefix . '%')
            ->orderByDesc('reference_bon')->value('reference_bon');
        $num = $dernier ? ((int) substr($dernier, strlen($prefix)) + 1) : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}

EOF
echo '  ✅ SortieStock.php'

cat > app/Models/SortieStockLigne.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SortieStockLigne extends Model
{
    use HasFactory;

    protected $fillable = [
        'sortie_stock_id', 'article_id',
        'quantite_demandee', 'quantite_accordee',
    ];

    protected $casts = [
        'quantite_demandee' => 'decimal:2',
        'quantite_accordee' => 'decimal:2',
    ];

    public function sortieStock(): BelongsTo
    {
        return $this->belongsTo(SortieStock::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}

EOF
echo '  ✅ SortieStockLigne.php'

cat > app/Models/StockCarburant.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\TypeCarburantEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockCarburant extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_carburant', 'quantite_recue', 'date_reception',
        'fournisseur_id', 'reference_bon', 'user_id', 'exercice_id',
    ];

    protected $casts = [
        'type_carburant' => TypeCarburantEnum::class,
        'quantite_recue' => 'decimal:2',
        'date_reception' => 'date',
    ];

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    /**
     * Stock disponible par type de carburant
     */
    public static function stockDisponible(?TypeCarburantEnum $type = null): float
    {
        $totalRecu = static::query()
            ->when($type, fn ($q) => $q->where('type_carburant', $type))
            ->sum('quantite_recue');

        $totalDistribue = DotationCarburant::query()
            ->when($type, fn ($q) => $q->where('type_carburant', $type))
            ->sum('quantite');

        return max(0, $totalRecu - $totalDistribue);
    }
}

EOF
echo '  ✅ StockCarburant.php'

cat > app/Models/User.php << 'EOF'
<?php

namespace App\Models;

use App\Enums\RoleEnum;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'service_id',
        'is_active',
        'photo_path',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'role' => RoleEnum::class,
            'is_active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }

    // ── Relations ──
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ── Accessors ──
    public function getNameAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    // ── Helpers ──
    public function isAdmin(): bool
    {
        return $this->role === RoleEnum::ADMIN;
    }

    public function hasRole(RoleEnum ...$roles): bool
    {
        return in_array($this->role, $roles);
    }
}

EOF
echo '  ✅ User.php'

echo ""
echo "═══════════════════════════════════════"
echo "  ÉTAPE 3: OBSERVER"
echo "═══════════════════════════════════════"


cat > app/Observers/AuditObserver.php << 'EOF'
<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log('create', $model, null, $model->toArray());
    }

    public function updated(Model $model): void
    {
        $old = $model->getOriginal();
        $new = $model->getChanges();

        unset($new['updated_at'], $old['updated_at']);

        if (!empty($new)) {
            $this->log('update', $model, $old, $new);
        }
    }

    public function deleted(Model $model): void
    {
        $this->log('delete', $model, $model->toArray(), null);
    }

    protected function log(string $action, Model $model, ?array $old, ?array $new): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model_type' => get_class($model),
                'model_id' => $model->getKey(),
                'old_values' => $old,
                'new_values' => $new,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('Audit log failed: ' . $e->getMessage());
        }
    }
}

EOF
echo '  ✅ AuditObserver.php'

echo ""
echo "═══════════════════════════════════════"
echo "  ÉTAPE 4: SEEDERS"
echo "═══════════════════════════════════════"


cat > database/seeders/DatabaseSeeder.php << 'EOF'
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Données de référence (pas de dépendances)
            ServiceSeeder::class,
            CategorieSeeder::class,
            FamilleArticleSeeder::class,
            ParametreSeeder::class,
            ExerciceSeeder::class,
            FournisseurSeeder::class,

            // 2. Utilisateurs (dépend de services)
            UserSeeder::class,
        ]);
    }
}

EOF
echo '  ✅ DatabaseSeeder.php'

cat > database/seeders/ExerciceSeeder.php << 'EOF'
<?php

namespace Database\Seeders;

use App\Models\Exercice;
use Illuminate\Database\Seeder;

class ExerciceSeeder extends Seeder
{
    public function run(): void
    {
        $annee = now()->year;

        Exercice::firstOrCreate(
            ['annee' => $annee],
            [
                'date_debut' => "{$annee}-01-01",
                'date_fin' => "{$annee}-12-31",
                'statut' => 'ouvert',
            ]
        );
    }
}

EOF
echo '  ✅ ExerciceSeeder.php'

cat > database/seeders/FournisseurSeeder.php << 'EOF'
<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = [
            [
                'raison_sociale' => 'Station SONACOP Kandi',
                'telephone' => '+229 95 00 00 01',
                'adresse' => 'Kandi Centre',
                'type' => 'carburant',
                'ville' => 'Kandi',
                'is_active' => true,
            ],
            [
                'raison_sociale' => 'Papeterie du Nord',
                'telephone' => '+229 95 00 00 02',
                'adresse' => 'Parakou',
                'type' => 'fournitures',
                'ville' => 'Parakou',
                'is_active' => true,
            ],
            [
                'raison_sociale' => 'InfoTech Bénin',
                'telephone' => '+229 95 00 00 03',
                'adresse' => 'Cotonou',
                'type' => 'mixte',
                'ville' => 'Cotonou',
                'is_active' => true,
            ],
        ];

        foreach ($fournisseurs as $f) {
            Fournisseur::firstOrCreate(
                ['raison_sociale' => $f['raison_sociale']],
                $f
            );
        }
    }
}

EOF
echo '  ✅ FournisseurSeeder.php'

cat > database/seeders/UserSeeder.php << 'EOF'
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gpc-kandi.bj'],
            [
                'nom' => 'Administrateur',
                'prenom' => 'GPC',
                'password' => Hash::make('Admin@2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'patrimoine@gpc-kandi.bj'],
            [
                'nom' => 'Patrimoine',
                'prenom' => 'Gestionnaire',
                'password' => Hash::make('Patrimoine@2026'),
                'role' => 'gestionnaire_patrimoine',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'carburant@gpc-kandi.bj'],
            [
                'nom' => 'Carburant',
                'prenom' => 'Gestionnaire',
                'password' => Hash::make('Carburant@2026'),
                'role' => 'gestionnaire_carburant',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'magasin@gpc-kandi.bj'],
            [
                'nom' => 'Magasinier',
                'prenom' => 'GPC',
                'password' => Hash::make('Magasin@2026'),
                'role' => 'magasinier',
                'is_active' => true,
            ]
        );
    }
}

EOF
echo '  ✅ UserSeeder.php'

echo ""
echo "═══════════════════════════════════════"
echo "  ✅ INSTALLATION TERMINÉE!"
echo "═══════════════════════════════════════"
echo ""
echo "📊 Récapitulatif:"
echo "  - 18 Enums dans app/Enums/"
echo "  - 27 Models dans app/Models/"
echo "  -  1 Observer dans app/Observers/"
echo "  -  7 Seeders dans database/seeders/"
echo ""
echo "📌 Prochaines étapes:"
echo "  1. php artisan migrate:fresh --seed"
echo "  2. php artisan serve"
echo "  3. Se connecter: admin@gpc-kandi.bj / Admin@2026"
echo ""

echo "═══════════════════════════════════════"
echo "  ÉTAPE 5: ENREGISTRER L'OBSERVER"
echo "═══════════════════════════════════════"

# Créer/remplacer le AppServiceProvider avec l'enregistrement des observers
cat > app/Providers/AppServiceProvider.php << 'EOF'
<?php

namespace App\Providers;

use App\Models\Bien;
use App\Models\DotationCarburant;
use App\Models\EntreeStock;
use App\Models\SortieStock;
use App\Models\StockCarburant;
use App\Models\MouvementBien;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enregistrer l'observer d'audit sur les models critiques
        $modelsAudites = [
            Bien::class,
            DotationCarburant::class,
            StockCarburant::class,
            EntreeStock::class,
            SortieStock::class,
            MouvementBien::class,
        ];

        foreach ($modelsAudites as $model) {
            $model::observe(AuditObserver::class);
        }
    }
}
EOF
echo '  ✅ AppServiceProvider.php mis à jour'

echo ""
echo "═══════════════════════════════════════════════"
echo "  🎉 TOUT EST INSTALLÉ ! Exécutez maintenant:"
echo ""
echo "  php artisan migrate:fresh --seed"
echo ""
echo "  Puis connectez-vous sur /admin avec:"
echo "  📧 admin@gpc-kandi.bj"  
echo "  🔑 Admin@2026"
echo "═══════════════════════════════════════════════"
