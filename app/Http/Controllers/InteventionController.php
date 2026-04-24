<?php
namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Utilisateur;      // ← AJOUT : pour charger clients et techniciens
use App\Models\Competence;       // ← AJOUT : pour charger les compétences
use Illuminate\Http\Request;

class InteventionController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // AJOUT : Vue web — affiche intervention.blade.php
    // ─────────────────────────────────────────────────────────────
    public function webIndex(Request $request)
    {
        $search = $request->input('search');

        $query = Intervention::with(['client', 'technicien', 'competence']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($q2) use ($search) {
                    $q2->where('nom_user',    'like', "%$search%")
                       ->orWhere('prenom_user','like', "%$search%");
                })
                ->orWhereHas('technicien', function ($q2) use ($search) {
                    $q2->where('nom_user',    'like', "%$search%")
                       ->orWhere('prenom_user','like', "%$search%");
                })
                ->orWhere('note_int',        'like', "%$search%")
                ->orWhere('commentaire_int', 'like', "%$search%");
            });
        }

        return view('intervention', [
            'intervention_list' => $query->paginate(10),
            'search'            => $search,
            // listes pour les selects du formulaire
            'clients'           => Utilisateur::where('role_user', 'utilisateur')->get(),
            'techniciens'       => Utilisateur::where('role_user', 'technicien')->get(),
            'competences'       => Competence::all(),
        ]);
    }

    // ─────────────────────────────────────────────────────────────
    // EXISTANT — API liste (ajout du with() pour le blade)
    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        try {
            // AJOUT : with() pour que le JS puisse afficher client/technicien/compétence
            $interventions = Intervention::with(['client', 'technicien', 'competence'])->get();
            return response()->json($interventions, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to retrieve interventions',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EXISTANT — store() — ajout du with() dans la réponse
    // ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'date_int'         => 'required|date',
            'note_int'         => 'sometimes|integer|min:0|max:65535',
            'commentaire_int'  => 'nullable|string',
            'code_user_client' => 'required|string|exists:utilisateurs,code_user',
            'code_user_techn'  => 'required|string|exists:utilisateurs,code_user',
            'code_comp'        => 'required|integer|exists:competences,code_comp',
        ]);
        try {
            $intervention = Intervention::create([
                'date_int'         => $request->date_int,
                'note_int'         => $request->note_int ?? 0,
                'commentaire_int'  => $request->commentaire_int,
                'code_user_client' => $request->code_user_client,
                'code_user_techn'  => $request->code_user_techn,
                'code_comp'        => $request->code_comp,
            ]);
            // AJOUT : charger les relations pour que refreshList() affiche les noms
            $intervention->load(['client', 'technicien', 'competence']);
            return response()->json($intervention, 201);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to create intervention',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EXISTANT — show() — ajout du with() pour le formulaire
    // ─────────────────────────────────────────────────────────────
    public function show(int $code_interv)
    {
        try {
            // AJOUT : with() pour que loadForEdit() récupère les relations
            $intervention = Intervention::with(['client', 'technicien', 'competence'])
                                        ->findOrFail($code_interv);
            return response()->json($intervention, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to retrieve intervention',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EXISTANT — update() — ajout du with() dans la réponse
    // ─────────────────────────────────────────────────────────────
    public function update(Request $request, int $code_interv)
    {
        $request->validate([
            'date_int'         => 'required|date',
            'note_int'         => 'sometimes|integer|min:0|max:65535',
            'commentaire_int'  => 'nullable|string',
            'code_user_client' => 'required|string|exists:utilisateurs,code_user',
            'code_user_techn'  => 'required|string|exists:utilisateurs,code_user',
            'code_comp'        => 'required|integer|exists:competences,code_comp',
        ]);
        try {
            $intervention = Intervention::findOrFail($code_interv);
            $intervention->update([
                'date_int'         => $request->date_int,
                'note_int'         => $request->note_int ?? $intervention->note_int,
                'commentaire_int'  => $request->commentaire_int,
                'code_user_client' => $request->code_user_client,
                'code_user_techn'  => $request->code_user_techn,
                'code_comp'        => $request->code_comp,
            ]);
            // AJOUT : recharger les relations pour que refreshList() soit à jour
            $intervention->load(['client', 'technicien', 'competence']);
            return response()->json($intervention, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to update intervention',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // EXISTANT — destroy() — aucune modification nécessaire
    // ─────────────────────────────────────────────────────────────
    public function destroy(int $code_interv)
    {
        try {
            $intervention = Intervention::findOrFail($code_interv);
            $intervention->delete();
            return response()->json(['message' => 'Intervention deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to delete intervention',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
