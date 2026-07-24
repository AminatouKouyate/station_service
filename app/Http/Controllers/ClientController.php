<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Contrôleur des clients — CRUD des clients (détaillants et grossistes). */
class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::withSum('ventes', 'prix_total');

        if ($search = $request->input('search')) {
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('adresse', 'like', "%{$search}%");
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $statsClients = (clone $query)->get();
        $nombreClients = $statsClients->count();
        $nombreGrossistes = $statsClients->where('type', 'grossiste')->count();
        $nombreDetaillants = $statsClients->where('type', 'detaillant')->count();
        $chiffreAffaires = $statsClients->sum('ventes_sum_prix_total');

        $clients = $query->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact(
            'clients',
            'nombreClients',
            'nombreGrossistes',
            'nombreDetaillants',
            'chiffreAffaires'
        ));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'type' => 'required|in:detaillant,grossiste',
        ]);

        $client = Client::create($request->only(['nom', 'telephone', 'adresse', 'email', 'type']));
        ActivityLog::log('client_ajoute', "Client « {$client->nom} » ajouté.", $client);

        return redirect()->route('clients.index')->with('success', 'Client ajouté avec succès.');
    }

    public function show(Client $client): View
    {
        $client->load(['ventes.produit', 'ventes.pompe']);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'type' => 'required|in:detaillant,grossiste',
        ]);

        $client->update($request->only(['nom', 'telephone', 'adresse', 'email', 'type']));
        ActivityLog::log('client_modifie', "Client « {$client->nom} » modifié.", $client);

        return redirect()->route('clients.index')->with('success', 'Client modifié avec succès.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        ActivityLog::log('client_supprime', "Client « {$client->nom} » supprimé.", $client);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès.');
    }
}
