<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Exporter les biens en PDF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:Arial, Helvetica, sans-serif; background:#f6f7fb; margin:0; padding:24px;}
        h1{margin:0 0 6px 0;}
        .hint{color:#444; margin:0 0 18px 0;}
        .box{background:#fff; border:1px solid #e6e8f0; border-radius:12px; padding:18px;}
        .grid{display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;}
        label{display:block; font-size:13px; color:#333; margin-bottom:6px;}
        select,input{width:100%; padding:10px; border:1px solid #d8dbe6; border-radius:10px; background:#fff;}
        .row{display:flex; gap:12px; align-items:end; margin-top:12px;}
        .btn{padding:12px 14px; border:0; border-radius:10px; cursor:pointer; font-weight:700;}
        .btn-primary{background:#111827; color:#fff;}
        .btn-secondary{background:#eef2ff; color:#111827;}
        .full{grid-column:1 / -1;}
        .note{font-size:12px; color:#666; margin-top:10px;}
        @media (max-width:900px){ .grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
    <h1>Exporter les biens en PDF</h1>
    <p class="hint">Sélectionne tes filtres, puis clique sur “Générer le PDF”.</p>

    <div class="box">
        <form method="POST" action="{{ route('biens.pdf.generate') }}">
            @csrf

            <div class="grid">
                <div>
                    <label>Exercice</label>
                    <select name="exercice_id">
                        <option value="">— Tous —</option>
                        @foreach($exercices as $e)
                            @php
                                $statut = $e->statut ?? null;

                                // ✅ Statut peut être Enum ou string
                                if ($statut instanceof \BackedEnum) {
                                    $statutLabel = $statut->value;
                                } else {
                                    $statutLabel = is_string($statut) ? $statut : null;
                                }
                            @endphp
                            <option value="{{ $e->id }}">
                                {{ $e->annee }}{!! $statutLabel ? ' <span style="color:#666">(' . e($statutLabel) . ')</span>' : '' !!}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Catégorie</label>
                    <select name="categorie_id">
                        <option value="">— Toutes —</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->libelle }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Service</label>
                    <select name="service_id">
                        <option value="">— Tous —</option>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->nom }}{{ (int)($s->is_active ?? 1) === 0 ? ' (Inactif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Nature</label>
                    <select name="nature">
                        <option value="">— Toutes —</option>
                        @foreach($natures as $n)
                            <option value="{{ $n['value'] }}">{{ $n['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>État</label>
                    <select name="etat">
                        <option value="">— Tous —</option>
                        @foreach($etats as $e)
                            <option value="{{ $e['value'] }}">{{ $e['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Orientation</label>
                    <select name="orientation">
                        <option value="portrait">Portrait</option>
                        <option value="landscape">Paysage</option>
                    </select>
                </div>

                <div>
                    <label>Date acquisition (du)</label>
                    <input type="date" name="date_from" />
                </div>

                <div>
                    <label>Date acquisition (au)</label>
                    <input type="date" name="date_to" />
                </div>

                <div class="full">
                    <div class="row">
                        <button class="btn btn-primary" type="submit">Générer le PDF</button>
                        <a class="btn btn-secondary" href="{{ url()->previous() }}">Retour</a>
                    </div>
                    <div class="note">
                        Le PDF inclut : numéro automatique, QR code, résumé, regroupements, pagination, signatures et cachet.
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
