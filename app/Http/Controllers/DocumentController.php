<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\Document;
use App\Models\Fournisseur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Contrôleur des documents commerciaux — gère les factures, bons de commande, livraison et réception. */
class DocumentController extends Controller
{
    /** Liste des documents avec filtres. Le gérant ne voit que les bons de livraison/réception. */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Document::class);

        $query = Document::with(['client', 'fournisseur', 'user'])->latest();

        $user = auth()->user();
        $typeLabels = Document::typeLabels();

        if ($user->isGerant()) {
            $allowedTypes = [Document::TYPE_BON_LIVRAISON, Document::TYPE_BON_RECEPTION];
            $query->whereIn('type', $allowedTypes);
            $typeLabels = array_intersect_key($typeLabels, array_flip($allowedTypes));
        } elseif ($user->isComptable()) {
            $allowedTypes = [Document::TYPE_PROFORMA, Document::TYPE_FACTURE, Document::TYPE_BON_LIVRAISON, Document::TYPE_BON_RECEPTION];
            $query->whereIn('type', $allowedTypes);
            $typeLabels = array_intersect_key($typeLabels, array_flip($allowedTypes));
        }

        if ($search = $request->input('search')) {
            $query->where('numero', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($q) => $q->where('nom', 'like', "%{$search}%"))
                  ->orWhereHas('fournisseur', fn($q) => $q->where('nom', 'like', "%{$search}%"));
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombreDocuments = (clone $query)->count();
        $nombreFactures = (clone $query)->where('type', Document::TYPE_FACTURE)->count();
        $nombreProformas = (clone $query)->where('type', Document::TYPE_PROFORMA)->count();
        $nombreBons = (clone $query)->whereIn('type', [
            Document::TYPE_BON_COMMANDE,
            Document::TYPE_BON_LIVRAISON,
            Document::TYPE_BON_RECEPTION,
        ])->count();

        $documents = $query->paginate(15)->withQueryString();

        return view('documents.index', compact(
            'documents',
            'typeLabels',
            'nombreDocuments',
            'nombreFactures',
            'nombreProformas',
            'nombreBons'
        ));
    }

    /** Formulaire de création d'un document avec type pré-sélectionné. */
    public function create(Request $request): View
    {
        $this->authorize('create', Document::class);

        $clients = Client::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();

        $user = auth()->user();
        $defaultType = $user->isGerant() ? Document::TYPE_BON_LIVRAISON : Document::TYPE_FACTURE;
        $type = $request->input('type', $defaultType);

        if ($user->isGerant() && !in_array($type, [Document::TYPE_BON_LIVRAISON, Document::TYPE_BON_RECEPTION])) {
            abort(403);
        }

        if ($user->isComptable() && $type === Document::TYPE_BON_COMMANDE) {
            abort(403);
        }

        $typeLabels = Document::typeLabels();
        $typeLabel = $typeLabels[$type] ?? 'Document';
        $selectedClientId = $request->input('client_id');
        $selectedFournisseurId = $request->input('fournisseur_id');

        return view('documents.create', compact(
            'clients',
            'fournisseurs',
            'type',
            'typeLabel',
            'selectedClientId',
            'selectedFournisseurId'
        ));
    }

    /** Enregistre un nouveau document avec ses lignes de détail et calcule le montant total. */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Document::class);

        $data = $request->validate([
            'type' => 'required|in:' . implode(',', Document::types()),
            'client_id' => 'nullable|exists:clients,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'notes' => 'nullable|string',
            'lignes' => 'required|array|min:1',
            'lignes.*.designation' => 'required|string|max:255',
            'lignes.*.quantite' => 'required|numeric|min:0.01',
            // IMPORTANT : les prix ne sont jamais requis pour un bon de commande
            'lignes.*.prix_unitaire' => 'nullable|numeric|min:0',
        ]);

        try {
            $document = DB::transaction(function () use ($data) {
                $isBonCommande = ($data['type'] === Document::TYPE_BON_COMMANDE);
                $masquerPrix = auth()->user()->isGerant() || $isBonCommande;

                $document = Document::create([
                    'type' => $data['type'],
                    'numero' => Document::generateNumero($data['type']),
                    'client_id' => $data['client_id'] ?? null,
                    'fournisseur_id' => $data['fournisseur_id'] ?? null,
                    'user_id' => auth()->id(),
                    'date_document' => today(),
                    'notes' => $data['notes'] ?? null,
                    'montant_total' => 0,
                ]);

                $total = 0;
                foreach ($data['lignes'] as $ligne) {
                    $prixUnitaire = $masquerPrix ? 0 : ($ligne['prix_unitaire'] ?? 0);
                    $montant = $masquerPrix ? 0 : round($ligne['quantite'] * $prixUnitaire, 2);

                    $document->lignes()->create([
                        'designation' => $ligne['designation'],
                        'quantite' => $ligne['quantite'],
                        'prix_unitaire' => $prixUnitaire,
                        'montant' => $montant,
                    ]);

                    $total += $montant;
                }

                $document->update(['montant_total' => $masquerPrix ? 0 : $total]);

                return $document;
            });

            ActivityLog::log('document_cree', "Document {$document->numero} ({$document->type}) créé.", $document);

            return redirect()->route('documents.show', $document)
                ->with('success', 'Document créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /** Affiche le détail d'un document. */
    public function show(Document $document): View
    {
        $this->authorize('view', $document);
        $document->load(['client', 'fournisseur', 'user', 'lignes']);

        return view('documents.show', compact('document'));
    }

    /** Génère la vue d'impression du document (format facture). */
    public function print(Document $document): View
    {
        $this->authorize('print', $document);
        $document->load(['client', 'fournisseur', 'user', 'lignes']);

        return view('documents.facture-print', compact('document'));
    }

    /** Supprime un document. */
    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);
        ActivityLog::log('document_supprime', "Document {$document->numero} ({$document->type}) supprimé.", $document);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé avec succès.');
    }
}
