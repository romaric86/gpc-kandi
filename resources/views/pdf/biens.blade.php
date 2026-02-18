<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapport des biens</title>
    <style>
        @page { margin: 120px 28px 120px 28px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #111; }
        .header { position: fixed; top: -98px; left: 0; right: 0; height: 92px; }
        .footer { position: fixed; bottom: -92px; left: 0; right: 0; height: 84px; }

        .hline { border-bottom: 1px solid #ddd; margin: 6px 0; }
        .title { font-size: 14px; font-weight: 700; }
        .muted { color: #666; }
        .small { font-size: 10px; }
        .grid { display: table; width: 100%; }
        .col { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        .center { text-align: center; }
        .box { border: 1px solid #e5e5e5; border-radius: 6px; padding: 8px; margin-top: 8px; }
        .badge { display: inline-block; padding: 2px 6px; border: 1px solid #ddd; border-radius: 999px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #e5e5e5; padding: 6px 6px; }
        th { background: #f3f4f6; font-weight: 700; }
        .no-border td, .no-border th { border: none; }
        .sig { height: 90px; }
        .w-50 { width: 50%; }
        .w-33 { width: 33.33%; }
        .w-25 { width: 25%; }
        .mt8 { margin-top: 8px; }
        .mt12 { margin-top: 12px; }
        .mt16 { margin-top: 16px; }
    </style>
</head>
<body>

@php
    // ---- Helpers logo/cachet (base64) ----
    $logoPath   = public_path('images/commune-logo.png');
    $cachetPath = public_path('images/cachet.png');

    $logoData = file_exists($logoPath) ? ('data:image/png;base64,' . base64_encode(file_get_contents($logoPath))) : null;
    $cachetData = file_exists($cachetPath) ? ('data:image/png;base64,' . base64_encode(file_get_contents($cachetPath))) : null;

    $fmtMoney = function ($n) {
        return number_format((float) $n, 0, ',', ' ') . ' FCFA';
    };
@endphp

<div class="header">
    <div class="grid">
        <div class="col w-25">
            @if($logoData)
                <img src="{{ $logoData }}" style="height:72px;" alt="Logo" />
            @else
                <div class="box center small muted" style="height:72px; line-height:72px;">Logo</div>
            @endif
        </div>

        <div class="col center">
            <div class="title">RÉPUBLIQUE DU BÉNIN</div>
            <div class="muted">COMMUNE DE KANDI</div>
            <div class="small">Secrétariat Exécutif — Comptabilité Matière / Patrimoine</div>
            <div class="hline"></div>
            <div class="title">RAPPORT DES BIENS</div>
        </div>

        <div class="col w-25 right">
            <div><strong>N° :</strong> {{ $reportNumber ?? '—' }}</div>
            <div><strong>Date :</strong> {{ ($generatedAt ?? now())->format('d/m/Y H:i') }}</div>
            <div class="mt8">
                {!! $qrSvg ?? '' !!}
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <div class="hline"></div>
    <div class="grid">
        <div class="col">
            <div class="small muted">
                Document généré automatiquement — Commune de Kandi — Gestion du patrimoine
            </div>
        </div>
        <div class="col right">
            <div class="small muted">
                Page <span class="pageNumber"></span> / <span class="totalPages"></span>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Filtres --}}
<div class="box">
    <div class="grid">
        <div class="col">
            <strong>Filtres :</strong>
            <span class="badge">Exercice : {{ $filters['exercice'] ?? 'Tous' }}</span>
            <span class="badge">Catégorie : {{ $filters['categorie'] ?? 'Toutes' }}</span>
            <span class="badge">Service : {{ $filters['service'] ?? 'Tous' }}</span>
            <span class="badge">Nature : {{ $filters['nature'] ?? 'Toutes' }}</span>
            <span class="badge">État : {{ $filters['etat'] ?? 'Tous' }}</span>
        </div>
        <div class="col right">
            <span class="badge">Du : {{ $filters['date_from'] ?? '—' }}</span>
            <span class="badge">Au : {{ $filters['date_to'] ?? '—' }}</span>
        </div>
    </div>
</div>

{{-- ✅ Résumé financier --}}
<div class="box mt8">
    <div class="grid">
        <div class="col w-50">
            <div><strong>Nombre total de biens :</strong> {{ $totalBiens ?? 0 }}</div>
            <div><strong>Total valeur acquisition :</strong> {{ $fmtMoney($totalValeur ?? 0) }}</div>
        </div>
        <div class="col w-50 right">
            <div class="muted small">NB : Montants calculés sur la base des valeurs d’acquisition saisies.</div>
        </div>
    </div>
</div>

{{-- ✅ Regroupements --}}
<div class="grid mt8">
    <div class="col w-50" style="padding-right:6px;">
        <div class="box">
            <strong>Regroupement par catégorie</strong>
            <table>
                <thead>
                <tr>
                    <th>Catégorie</th>
                    <th class="right">Nb</th>
                    <th class="right">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach(($byCategorie ?? collect()) as $lib => $row)
                    <tr>
                        <td>{{ $lib }}</td>
                        <td class="right">{{ $row['count'] ?? 0 }}</td>
                        <td class="right">{{ $fmtMoney($row['total'] ?? 0) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col w-50" style="padding-left:6px;">
        <div class="box">
            <strong>Regroupement par état</strong>
            <table>
                <thead>
                <tr>
                    <th>État</th>
                    <th class="right">Nb</th>
                    <th class="right">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach(($byEtat ?? collect()) as $etat => $row)
                    <tr>
                        <td>{{ $etat }}</td>
                        <td class="right">{{ $row['count'] ?? 0 }}</td>
                        <td class="right">{{ $fmtMoney($row['total'] ?? 0) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ✅ Tableau détaillé --}}
<div class="mt12">
    <table>
        <thead>
        <tr>
            <th style="width:14%;">Code</th>
            <th>Désignation</th>
            <th style="width:14%;">Catégorie</th>
            <th style="width:12%;">Nature</th>
            <th style="width:14%;">Service</th>
            <th style="width:10%;">État</th>
            <th style="width:12%;" class="right">Valeur</th>
            <th style="width:12%;">Acquisition</th>
        </tr>
        </thead>
        <tbody>
        @forelse($biens as $b)
            <tr>
                <td>{{ $b->code_inventaire }}</td>
                <td>{{ $b->designation }}</td>
                <td>{{ $b->categorie?->libelle ?? '—' }}</td>
                <td>{{ $b->categorie?->nature?->value ?? $b->categorie?->nature ?? '—' }}</td>
                <td>{{ $b->service?->nom ?? '—' }}</td>
                <td>{{ method_exists($b, 'getEtatLabel') ? $b->getEtatLabel() : ($b->etat ?? '—') }}</td>
                <td class="right">{{ $fmtMoney($b->valeur_acquisition ?? 0) }}</td>
                <td>{{ optional($b->date_acquisition)->format('d/m/Y') ?? '—' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="center muted">Aucun bien ne correspond à ces filtres.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- ✅ Signatures + Cachet --}}
<div class="mt16 box">
    <div class="grid">
        <div class="col w-50">
            <div><strong>Gestionnaire (Comptable matière)</strong></div>
            <div class="sig"></div>
            <div class="small muted">Nom, Prénoms & Signature</div>
        </div>
        <div class="col w-50 right">
            <div><strong>Ordonnateur (SE / Autorité)</strong></div>
            <div class="sig"></div>
            <div class="small muted">Nom, Prénoms & Signature</div>
        </div>
    </div>

    <div class="mt12 right">
        @if($cachetData)
            <img src="{{ $cachetData }}" style="height:80px;" alt="Cachet" />
        @else
            <span class="muted small">Cachet (optionnel)</span>
        @endif
    </div>
</div>

{{-- ✅ Pagination DomPDF --}}
<script type="text/php">
if (isset($pdf)) {
    $pdf->page_script('
        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
        $size = 9;
        $pageText = "Page " . $PAGE_NUM . " / " . $PAGE_COUNT;
        $pdf->text(520, 820, $pageText, $font, $size);
    ');
}
</script>

</body>
</html>
