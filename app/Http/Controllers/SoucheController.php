<?php

namespace App\Http\Controllers;

use App\Models\Souche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SoucheController extends Controller
{
    public function index()
    {
        $yearOk = Souche::yearSupport();
        $all = Souche::orderBy('type')->get();
        $year = (int) now()->format('Y');

        $history = [];
        if ($yearOk) {
            try {
                if (Schema::hasTable('souche_rollovers')) {
                    foreach (DB::table('souche_rollovers')->orderByDesc('year')->limit(400)->get() as $h) {
                        $history[$h->souche_id][] = $h;
                    }
                }
            } catch (\Throwable $e) { $history = []; }
        }

        // une ligne par souche, avec ce que la page affiche : prochain numéro, années à venir, historique
        $rows = [];
        foreach ($all as $s) {
            $meta = Souche::TYPES[$s->type] ?? [$s->name ?: $s->type, 'Autres', 'fa-hashtag'];
            $yearly = $yearOk && $s->year_mode === 'yearly';
            $forecast = [];
            if ($yearly) {
                $base = (int) ($s->current_year ?: $year);
                for ($y = $base + 1; $y <= $base + 3; $y++) {
                    $p = $s->prefix_pattern !== null ? Souche::render($s->prefix_pattern, $y) : $s->prefix;
                    $x = $s->suffix_pattern !== null ? Souche::render($s->suffix_pattern, $y) : $s->suffix;
                    $forecast[] = ['year' => $y, 'first' => ($p ?? '') . ($x ?? '') . str_pad((string) ((int) $s->start_number + 1), (int) $s->number_length, '0', STR_PAD_LEFT)];
                }
            }
            $rows[] = [
                'id' => $s->id, 'type' => $s->type, 'code' => $s->code, 'name' => $s->name, 'label' => $meta[0], 'group' => $meta[1], 'icon' => $meta[2],
                'prefix' => (string) $s->prefix, 'suffix' => (string) $s->suffix, 'length' => (int) $s->number_length, 'last' => (int) $s->last_number,
                'next' => $s->getNextNumber(),
                'yearly' => $yearly, 'year' => $yearOk ? (int) $s->current_year : null, 'start' => $yearOk ? (int) $s->start_number : 0,
                'prefix_in' => $yearOk && $s->prefix_pattern !== null ? $s->prefix_pattern : (string) $s->prefix,
                'suffix_in' => $yearOk && $s->suffix_pattern !== null ? $s->suffix_pattern : (string) $s->suffix,
                'forecast' => $forecast,
                'history' => array_map(function ($h) { return ['year' => (int) $h->year, 'last' => (int) $h->last_number, 'prefix' => (string) $h->prefix, 'suffix' => (string) $h->suffix]; }, array_slice($history[$s->id] ?? [], 0, 4)),
            ];
        }

        $have = $all->pluck('type')->all();
        $missing = [];
        foreach (Souche::TYPES as $t => $m) if (!in_array($t, $have, true)) $missing[] = ['type' => $t, 'label' => $m[0], 'group' => $m[1]];

        return view('souches', ['rows' => $rows, 'missing' => $missing, 'types' => Souche::TYPES, 'yearOk' => $yearOk, 'year' => $year]);
    }

    /** Valide le formulaire et prépare les colonnes à enregistrer (résolution des {AA}/{AAAA}). */
    private function payload(Request $request, Souche $souche = null)
    {
        $yearOk = Souche::yearSupport();
        $rules = [
            'code' => 'required|string|max:100|unique:souches,code' . ($souche ? ',' . $souche->id : ''),
            'name' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:60',
            'suffix' => 'nullable|string|max:60',
            'number_length' => 'required|integer|min:1|max:10',
            'last_number' => 'required|integer|min:0',
            'year_mode' => 'nullable|in:manual,yearly',
            'start_number' => 'nullable|integer|min:0',
        ];
        $messages = [
            'code.unique' => 'Ce code existe déjà.', 'code.required' => 'Le code est obligatoire.', 'name.required' => 'Le nom est obligatoire.',
            'number_length.min' => 'La longueur doit être d\'au moins 1 chiffre.', 'number_length.max' => 'La longueur est limitée à 10 chiffres.',
            'last_number.integer' => 'Le dernier numéro doit être un nombre entier.', 'last_number.min' => 'Le dernier numéro ne peut pas être négatif.',
        ];
        $data = $request->validate($rules, $messages);

        $prefixIn = trim((string) ($data['prefix'] ?? ''));
        $suffixIn = trim((string) ($data['suffix'] ?? ''));
        $yearly = $yearOk && ($data['year_mode'] ?? 'manual') === 'yearly';
        // année utilisée pour remplacer {AA}/{AAAA} : celle de la souche si elle a déjà été avancée (ex. passée à 2027 en décembre)
        $year = $yearly && $souche && $souche->current_year ? (int) $souche->current_year : (int) now()->format('Y');

        // l'année ({AA} / {AAAA}) se met uniquement dans le suffixe
        if (Souche::hasYearToken($prefixIn)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['prefix' => 'L\'année se met dans le suffixe, pas dans le préfixe : écrivez {AA} (26) ou {AAAA} (2026) dans le champ Suffixe.']);
        }
        if ($yearly && !Souche::hasYearToken($suffixIn)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'suffix' => 'Pour repartir de 1 chaque année, mettez l\'année dans le suffixe : {AA} (26) ou {AAAA} (2026). Sinon les numéros seraient en double.',
            ]);
        }
        if ($souche && (int) $data['last_number'] < (int) $souche->last_number && !$request->boolean('allow_lower')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'last_number' => 'Vous baissez le dernier numéro (' . $souche->last_number . ' → ' . $data['last_number'] . ') : des numéros déjà utilisés pourraient être redonnés. Cochez « Je confirme » pour continuer.',
            ]);
        }

        $out = [
            'code' => $data['code'], 'name' => $data['name'],
            'prefix' => Souche::render($prefixIn, $year), 'suffix' => Souche::render($suffixIn, $year),
            'number_length' => (int) $data['number_length'], 'last_number' => (int) $data['last_number'],
        ];
        if ($yearOk) {
            $out['year_mode'] = $yearly ? 'yearly' : 'manual';
            $out['prefix_pattern'] = null;
            $out['suffix_pattern'] = Souche::hasYearToken($suffixIn) ? $suffixIn : null;
            $out['start_number'] = (int) ($data['start_number'] ?? 0);
            $out['current_year'] = $yearly ? ($souche && $souche->current_year ? (int) $souche->current_year : $year) : null;
        }
        return $out;
    }

    public function store(Request $request)
    {
        $request->validate(['type' => 'required|string|max:60|unique:souches,type'], ['type.required' => 'Choisissez le type de document.', 'type.unique' => 'Il existe déjà une souche pour ce type de document.']);
        $data = $this->payload($request);
        $data['type'] = $request->input('type');
        Souche::create($data);

        return redirect()->route('souches.index')->with('success', 'Souche « ' . $data['name'] . ' » créée.');
    }

    public function update(Request $request, $id)
    {
        $souche = Souche::findOrFail($id);

        // « Passer à l'année suivante maintenant » (sans formulaire complet)
        if ($request->input('action') === 'rollover_now') {
            if (!Souche::yearSupport() || $souche->year_mode !== 'yearly') {
                return redirect()->route('souches.index')->with('error', 'Cette souche n\'est pas en mode « par année ».');
            }
            $target = (int) $souche->current_year + 1;
            if ($target > (int) now()->format('Y') + 1) {
                return redirect()->route('souches.index')->with('error', 'Vous êtes déjà passé à ' . $souche->current_year . ' : impossible d\'aller plus loin.');
            }
            DB::transaction(function () use ($id, &$souche, $target) {
                $souche = Souche::where('id', $id)->lockForUpdate()->first();
                $souche->applyYearRollover($target);
            });
            return redirect()->route('souches.index')->with('success', 'Souche « ' . $souche->name . ' » passée à ' . $souche->current_year . ' : prochain numéro ' . $souche->getNextNumber() . '.');
        }

        $data = $this->payload($request, $souche);
        $souche->update($data);

        return redirect()->route('souches.index')->with('success', 'Souche « ' . $souche->name . ' » mise à jour. Prochain numéro : ' . $souche->fresh()->getNextNumber() . '.');
    }

    public function destroy($id)
    {
        $s = Souche::findOrFail($id);
        $name = $s->name;
        $s->delete();
        return redirect()->route('souches.index')->with('success', 'Souche « ' . $name . ' » supprimée. Les documents de ce type ne pourront plus être créés tant qu\'elle n\'est pas recréée.');
    }

    /**
     * Génère le prochain code basé sur la souche d’un type donné (même format que le reste de l'ERP :
     * préfixe . suffixe . numéro).
     */
    public static function generateNextCode($type)
    {
        return DB::transaction(function () use ($type) {
            $souche = Souche::where('type', $type)->lockForUpdate()->first();
            if (!$souche) return null;
            $souche->last_number += 1;
            $souche->save();
            return $souche->formatNumber($souche->last_number);
        });
    }
}
