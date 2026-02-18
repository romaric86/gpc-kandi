<?php

namespace App\Http\Controllers;

use App\Enums\EtatBienEnum;
use App\Enums\EtatImmatEnum;
use App\Enums\NatureEnum;
use App\Models\Bien;
use App\Models\Categorie;
use App\Models\Exercice;
use App\Models\Service;
use App\Services\RapportNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BienPdfController extends Controller
{
    public function form(Request $request)
    {
        $categories = Categorie::query()
            ->orderBy('libelle')
            ->get(['id', 'libelle', 'nature']);

        $services = Service::query()
            ->orderBy('nom')
            ->get(['id', 'nom', 'is_active']);

        $exercices = Exercice::query()
            ->orderByDesc('annee')
            ->get(['id', 'annee', 'statut']);

        $etats = collect(EtatBienEnum::cases())
            ->merge(EtatImmatEnum::cases())
            ->map(fn ($e) => [
                'value' => $e->value,
                'label' => method_exists($e, 'label') ? $e->label() : $e->value,
            ])
            ->values();

        $natures = collect(NatureEnum::cases())
            ->map(fn ($n) => [
                'value' => $n->value,
                'label' => method_exists($n, 'label') ? $n->label() : $n->value,
            ])
            ->values();

        return view('pdf.biens-form', compact('categories', 'services', 'exercices', 'etats', 'natures'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'exercice_id' => ['nullable', 'integer'],
            'categorie_id' => ['nullable', 'integer'],
            'service_id' => ['nullable', 'integer'],
            'nature' => ['nullable', 'string'],
            'etat' => ['nullable', 'string'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'orientation' => ['nullable', 'in:portrait,landscape'],
        ]);

        $query = Bien::query()->with(['categorie', 'service', 'exercice']);

        $query->when($data['exercice_id'] ?? null, fn ($q, $v) => $q->where('exercice_id', $v));
        $query->when($data['categorie_id'] ?? null, fn ($q, $v) => $q->where('categorie_id', $v));
        $query->when($data['service_id'] ?? null, fn ($q, $v) => $q->where('service_id', $v));
        $query->when($data['nature'] ?? null, fn ($q, $v) => $q->whereHas('categorie', fn ($cq) => $cq->where('nature', $v)));
        $query->when($data['etat'] ?? null, fn ($q, $v) => $q->where('etat', $v));
        $query->when($data['date_from'] ?? null, fn ($q, $v) => $q->whereDate('date_acquisition', '>=', $v));
        $query->when($data['date_to'] ?? null, fn ($q, $v) => $q->whereDate('date_acquisition', '<=', $v));

        $biens = $query->orderBy('code_inventaire')->get();

        // ✅ Numéro de rapport (PRO+)
        $reportNumber = RapportNumberService::next('BIENS');

        // ✅ QR code du rapport (contient numéro + date + total)
        $qrPayload = json_encode([
            'type' => 'BIENS',
            'numero' => $reportNumber,
            'date' => now()->format('Y-m-d H:i:s'),
            'count' => $biens->count(),
        ], JSON_UNESCAPED_UNICODE);

        $qrSvg = QrCode::format('svg')->size(120)->generate($qrPayload);

        // ✅ Stats
        $totalBiens = $biens->count();
        $totalValeur = (float) $biens->sum('valeur_acquisition');

        // Regroupements
        $byCategorie = $biens->groupBy(fn ($b) => $b->categorie?->libelle ?? 'Sans catégorie')
            ->map(fn ($items) => [
                'count' => $items->count(),
                'total' => (float) $items->sum('valeur_acquisition'),
            ])
            ->sortKeys();

        $byEtat = $biens->groupBy(fn ($b) => (string) ($b->getEtatLabel() ?? $b->etat))
            ->map(fn ($items) => [
                'count' => $items->count(),
                'total' => (float) $items->sum('valeur_acquisition'),
            ])
            ->sortKeys();

        $filters = [
            'exercice' => ($data['exercice_id'] ?? null) ? optional(Exercice::find($data['exercice_id']))->annee : null,
            'categorie' => ($data['categorie_id'] ?? null) ? optional(Categorie::find($data['categorie_id']))->libelle : null,
            'service' => ($data['service_id'] ?? null) ? optional(Service::find($data['service_id']))->nom : null,
            'nature' => $data['nature'] ?? null,
            'etat' => $data['etat'] ?? null,
            'date_from' => $data['date_from'] ?? null,
            'date_to' => $data['date_to'] ?? null,
        ];

        $orientation = $data['orientation'] ?? 'portrait';

        $pdf = Pdf::loadView('pdf.biens', [
            'biens' => $biens,
            'filters' => $filters,
            'generatedAt' => now(),
            'reportNumber' => $reportNumber,
            'qrSvg' => $qrSvg,
            'totalBiens' => $totalBiens,
            'totalValeur' => $totalValeur,
            'byCategorie' => $byCategorie,
            'byEtat' => $byEtat,
        ])->setPaper('a4', $orientation);

        $name = 'rapport_biens_' . now()->format('Ymd_His') . '_' . Str::random(4) . '.pdf';

        return $pdf->download($name);
    }
}
