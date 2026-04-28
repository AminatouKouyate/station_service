<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Document;
use App\Models\Fournisseur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Document::with(['client', 'fournisseur', 'user'])->latest();

        if ($search = $request->input('search')) {
            $query->where('numero', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($q) => $q->where('nom', 'like', "%{$search}%"))
                  ->orWhereHas('fournisseur', fn($q) => $q->where('nom', 'like', "%{$search}%"));
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $documents = $query->paginate(15)->withQueryString();

        return view('documents.index', compact('documents'));
    }

    public function create(Request $request): View
    {
        $clients = Client::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $type = $request->input('type', Document::TYPE_FACTURE);

        return view('documents.create', compact('clients', 'fournisseurs', 'type'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => 'required|in:' . implode(',', Document::types()),
            'client_id' => 'nullable|exists:clients,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'date_document' => 'required|date',
            'notes' => 'nullable|string',
            'lignes' => 'required|array|min:1',
            'lignes.*.designation' => 'required|string|max:255',
            'lignes.*.quantite' => 'required|numeric|min:0.01',
            'lignes.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        $document = DB::transaction(function () use ($data) {
            $document = Document::create([
                'type' => $data['type'],
                'numero' => Document::generateNumero($data['type']),
                'client_id' => $data['client_id'] ?? null,
                'fournisseur_id' => $data['fournisseur_id'] ?? null,
                'user_id' => auth()->id(),
                'date_document' => $data['date_document'],
                'notes' => $data['notes'] ?? null,
                'montant_total' => 0,
            ]);

            $total = 0;
            foreach ($data['lignes'] as $ligne) {
                $montant = round($ligne['quantite'] * $ligne['prix_unitaire'], 2);
                $document->lignes()->create([
                    'designation' => $ligne['designation'],
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prix_unitaire'],
                    'montant' => $montant,
                ]);
                $total += $montant;
            }

            $document->update(['montant_total' => $total]);

            return $document;
        });

        return redirect()->route('documents.show', $document)->with('success', 'Document créé avec succès.');
    }

    public function show(Document $document): View
    {
        $document->load(['client', 'fournisseur', 'user', 'lignes']);

        return view('documents.show', compact('document'));
    }

    public function print(Document $document): View
    {
        $document->load(['client', 'fournisseur', 'user', 'lignes']);

        return view('documents.facture-print', compact('document'));
    }

    public function destroy(Document $document): RedirectResponse
    {
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé avec succès.');
    }
}
