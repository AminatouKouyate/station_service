<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Fournisseur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur des fournisseurs — CRUD des fournisseurs de carburant. */
class FournisseurController extends Controller
{
    public function index(Request $request): View
    {
        $query = Fournisseur::withCount('approvisionnements')
            ->withSum(['approvisionnements as appros_montant' => fn ($q) => $q->where('statut', 'valide')], 'prix_total');

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('contact', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $stats = (clone $query)->get();
        $nombreFournisseurs = $stats->count();
        $totalApprovisionnements = $stats->sum('approvisionnements_count');
        $montantApprovisionnements = $stats->sum('appros_montant');

        $fournisseurs = $query->latest()->paginate(10)->withQueryString();

        return view('fournisseurs.index', compact(
            'fournisseurs',
            'nombreFournisseurs',
            'totalApprovisionnements',
            'montantApprovisionnements'
        ));
    }

    public function create(): View
    {
        return view('fournisseurs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
        ]);

        $fournisseur = Fournisseur::create($request->only(['nom', 'contact', 'telephone']));
        ActivityLog::log('fournisseur_ajoute', "Fournisseur « {$fournisseur->nom} » ajouté.", $fournisseur);

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur ajouté avec succès.');
    }

    public function show(Fournisseur $fournisseur): View
    {
        $fournisseur->load(['approvisionnements.produit', 'approvisionnements.citerne']);

        return view('fournisseurs.show', compact('fournisseur'));
    }

    public function edit(Fournisseur $fournisseur): View
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
        ]);

        $fournisseur->update($request->only(['nom', 'contact', 'telephone']));
        ActivityLog::log('fournisseur_modifie', "Fournisseur « {$fournisseur->nom} » modifié.", $fournisseur);

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur modifié avec succès.');
    }

    public function destroy(Fournisseur $fournisseur): RedirectResponse
    {
        ActivityLog::log('fournisseur_supprime', "Fournisseur « {$fournisseur->nom} » supprimé.", $fournisseur);
        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé avec succès.');
    }
}
