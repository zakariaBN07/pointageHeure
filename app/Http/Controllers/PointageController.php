<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pointage;
use Carbon\Carbon;
use stdClass;

class PointageController extends Controller
{
    public function create(Request $request)
{
    // Mock data simple pour les affaires
    $affaire1 = new stdClass(); $affaire1->id = 1; $affaire1->code = 'AFF-2026-001'; $affaire1->nom = 'Projet Usine Auto';
    $affaire2 = new stdClass(); $affaire2->id = 2; $affaire2->code = 'AFF-2026-002'; $affaire2->nom = 'Installation Électrique';
    $affaires = [$affaire1, $affaire2];

    $dateDebut = $request->input('date_debut');
    $dateFin = $request->input('date_fin');

    // 1. Récupérer les pointages ordonnés en ascendant
    $query = Pointage::orderBy('date_pointage', 'asc');

    if ($dateDebut && $dateFin) {
        $query->whereBetween('date_pointage', [
            Carbon::parse($dateDebut)->startOfDay(),
            Carbon::parse($dateFin)->endOfDay()
        ]);
    }

    $rawHistorique = $query->get();

    // 2. Groupement par mois
    $currentMonthKey = Carbon::now()->format('Y-m'); // "2026-06"

    // Tri chronologique pur (Ascendant)
    $groupedByMonth = $rawHistorique->groupBy(function($item) {
        return Carbon::parse($item->date_pointage)->format('Y-m');
    })->sortKeys();

    $historiqueFinal = [];

    foreach ($groupedByMonth as $monthKey => $itemsInMonth) {
        $monthName = Carbon::parse($monthKey . '-01')->translatedFormat('F Y');

        // Map l-affaire code
        foreach($itemsInMonth as $item) {
            $item->affaire_code = ($item->affaire_id == 1) ? 'AFF-2026-001' : (($item->affaire_id == 2) ? 'AFF-2026-002' : 'AFF-INCONNU');
        }

        // Calcul du résumé groupé par ingénieur
        $summaryData = $itemsInMonth->groupBy('ingenieur_name')->map(function($ingItems, $ingName) {
            return [
                'ingenieur_name' => $ingName,
                'total_heures' => $ingItems->sum('heures'),
                'type_ingenieur' => $ingItems->first()->specialite_be ?? $ingItems->first()->type_ingenieur,
                'derniere_saisie' => Carbon::parse($ingItems->max('date_pointage'))->format('d/m/Y')
            ];
        });

              if (($dateDebut && $dateFin) || ($monthKey === $currentMonthKey)) {
            $historiqueFinal[] = [
                'id_bloc' => 'bloc_'.$monthKey,
                'type' => 'detail', // ouvert (Affiche directement le tableau des lignes)
                'month_name' => $monthName,
                'details' => $itemsInMonth,
                'summary' => $summaryData
            ];
        } else {
            $historiqueFinal[] = [
                'id_bloc' => 'bloc_'.$monthKey,
                'type' => 'summary', // collapsed (msedoud)
                'month_name' => $monthName,
                'details' => $itemsInMonth,
                'summary' => $summaryData
            ];
        }
    }

    return view('pointages.create', compact('affaires', 'historiqueFinal', 'dateDebut', 'dateFin'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingenieur_name' => 'required|string|max:255',
            'type_ingenieur' => 'required|string',
            'specialite_be'  => 'nullable|string',
            'affaire_id'     => 'required',
            'heures'         => 'required|numeric|min:0.5',
            'date_pointage'  => 'nullable|date',
        ]);

        // Ila l-user ma-chwasich date, n-diro la date dyal l-youm automatique
        if (empty($validated['date_pointage'])) {
            $validated['date_pointage'] = Carbon::now()->format('Y-m-d');
        }

        Pointage::create($validated);

       $pointage = Pointage::create($validated);

// Enregistrer f la session bch n-biynou l-bouton dial Nouveau Pointage
return redirect()->back()
    ->with('success', 'Pointage enregistré avec succès !')
    ->with('last_pointage_id', $pointage->id);

    }
}