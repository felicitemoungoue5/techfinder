@extends('template')
@section('main')

<div class="container mt-5">
    <h1 class="mb-4">Gestion des Interventions</h1>

    @if($search ?? false)
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle"></i>
            Résultats de recherche pour : <strong>"{{ $search }}"</strong>
        </div>
    @endif

    <!-- Barre de recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/web/interventions" class="row g-3">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" name="search"
                            placeholder="Rechercher par client, technicien, compétence ou note..."
                            value="{{ $search ?? '' }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                    @if($search ?? false)
                        <a href="/web/interventions" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des interventions -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Liste des Interventions</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="interventionsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>Code</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Technicien</th>
                            <th>Compétence</th>
                            <th>Note</th>
                            <th>Commentaire</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="interventionsTableBody">
                        @forelse($intervention_list as $intervention)
                            <tr data-id="{{ $intervention->code_int }}">
                                <td>{{ $intervention->code_int }}</td>
                                <td>{{ \Carbon\Carbon::parse($intervention->date_int)->format('d/m/Y') }}</td>
                                <td>
                                    @if($intervention->client)
                                        {{ $intervention->client->prenom_user }}
                                        {{ $intervention->client->nom_user }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($intervention->technicien)
                                        {{ $intervention->technicien->prenom_user }}
                                        {{ $intervention->technicien->nom_user }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($intervention->competence)
                                        <span class="badge bg-info text-dark">
                                            {{ $intervention->competence->lib_comp ?? $intervention->competence->code_comp }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($intervention->note_int !== null)
                                        <span class="badge {{ $intervention->note_int >= 7 ? 'bg-success' : ($intervention->note_int >= 4 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                            {{ $intervention->note_int }}/10
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span title="{{ $intervention->commentaire_int }}">
                                        {{ Str::limit($intervention->commentaire_int, 40) ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm me-1 btn-edit-row"
                                        data-id="{{ $intervention->code_int }}">
                                        <i class="fas fa-edit"></i> Modifier
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-row"
                                        data-id="{{ $intervention->code_int }}"
                                        data-label="Intervention #{{ $intervention->code_int }}">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Aucune intervention trouvée</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(isset($intervention_list) && $intervention_list->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        Affichage de {{ $intervention_list->firstItem() }} à {{ $intervention_list->lastItem() }}
                        sur {{ $intervention_list->total() }} interventions
                    </small>
                    {{ $intervention_list->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Formulaire ajout/modification -->
    <div class="card">
        <div class="card-header">
            <h5 id="formTitle">Ajouter une Intervention</h5>
        </div>
        <div class="card-body">
            <form id="interventionForm">
                <input type="hidden" id="interventionId" name="interventionId" value="">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date_int" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="date_int" name="date_int" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="note_int" class="form-label">Note (0–10)</label>
                        <input type="number" class="form-control" id="note_int" name="note_int"
                            min="0" max="10" step="0.5" placeholder="Ex: 8">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="code_user_client" class="form-label">Client *</label>
                        <select class="form-select" id="code_user_client" name="code_user_client" required>
                            <option value="">— Choisir un client —</option>
                            @foreach($clients ?? [] as $client)
                                <option value="{{ $client->code_user }}">
                                    {{ $client->prenom_user }} {{ $client->nom_user }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="code_user_techn" class="form-label">Technicien *</label>
                        <select class="form-select" id="code_user_techn" name="code_user_techn" required>
                            <option value="">— Choisir un technicien —</option>
                            @foreach($techniciens ?? [] as $tech)
                                <option value="{{ $tech->code_user }}">
                                    {{ $tech->prenom_user }} {{ $tech->nom_user }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="code_comp" class="form-label">Compétence *</label>
                        <select class="form-select" id="code_comp" name="code_comp" required>
                            <option value="">— Choisir une compétence —</option>
                            @foreach($competences ?? [] as $comp)
                                <option value="{{ $comp->code_comp }}">
                                    {{ $comp->lib_comp ?? $comp->code_comp }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="commentaire_int" class="form-label">Commentaire</label>
                        <textarea class="form-control" id="commentaire_int" name="commentaire_int"
                            rows="2" placeholder="Remarques sur l'intervention..."></textarea>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                    <button type="button" class="btn btn-secondary" id="btnClear">
                        <i class="fas fa-eraser"></i> Vider
                    </button>
                    <button type="button" class="btn btn-outline-secondary" id="btnCancel" style="display:none;">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer
                <strong id="deleteLabel"></strong> ?
                Cette action est irréversible.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Supprimer</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form              = document.getElementById('interventionForm');
    const formTitle         = document.getElementById('formTitle');
    const btnSubmit         = document.getElementById('btnSubmit');
    const btnClear          = document.getElementById('btnClear');
    const btnCancel         = document.getElementById('btnCancel');
    const interventionIdInput = document.getElementById('interventionId');
    const tableBody         = document.getElementById('interventionsTableBody');
    const csrfToken         = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    let isEditing           = false;
    let interventionToDelete = null;

    // ── Recherche en temps réel ──────────────────────────────────
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            tableBody.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                let found = false;
                for (let i = 0; i < cells.length - 1; i++) {
                    if (cells[i].textContent.toLowerCase().includes(term)) { found = true; break; }
                }
                row.style.display = found ? '' : 'none';
            });
        });
    }

    // ── Réinitialiser le formulaire ──────────────────────────────
    function clearForm() {
        form.reset();
        interventionIdInput.value = '';
        isEditing                 = false;
        formTitle.textContent     = 'Ajouter une Intervention';
        btnSubmit.innerHTML       = '<i class="fas fa-plus"></i> Ajouter';
        btnCancel.style.display   = 'none';
    }

    // ── Rafraîchir la liste ──────────────────────────────────────
    function refreshList() {
        fetch('/api/interventions', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            tableBody.innerHTML = '';
            if (!data.length) {
                tableBody.innerHTML = '<tr><td colspan="8" class="text-center">Aucune intervention trouvée</td></tr>';
                return;
            }
            data.forEach(i => {
                const date = i.date_int ? new Date(i.date_int).toLocaleDateString('fr-FR') : '—';
                const client = i.client ? `${i.client.prenom_user} ${i.client.nom_user}` : '—';
                const tech   = i.technicien ? `${i.technicien.prenom_user} ${i.technicien.nom_user}` : '—';
                const comp   = i.competence ? (i.competence.lib_comp || i.competence.code_comp) : '—';
                const note   = i.note_int !== null
                    ? `<span class="badge ${i.note_int >= 7 ? 'bg-success' : (i.note_int >= 4 ? 'bg-warning text-dark' : 'bg-danger')}">${i.note_int}/10</span>`
                    : '—';
                const commentaire = i.commentaire_int
                    ? (i.commentaire_int.length > 40 ? i.commentaire_int.slice(0,40)+'…' : i.commentaire_int)
                    : '—';

                const row = document.createElement('tr');
                row.setAttribute('data-id', i.code_int);
                row.innerHTML = `
                    <td>${i.code_int}</td>
                    <td>${date}</td>
                    <td>${client}</td>
                    <td>${tech}</td>
                    <td><span class="badge bg-info text-dark">${comp}</span></td>
                    <td>${note}</td>
                    <td title="${i.commentaire_int ?? ''}">${commentaire}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-1 btn-edit-row" data-id="${i.code_int}">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button class="btn btn-danger btn-sm btn-delete-row"
                            data-id="${i.code_int}"
                            data-label="Intervention #${i.code_int}">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>`;
                tableBody.appendChild(row);
            });
        })
        .catch(err => console.error('Erreur refresh :', err));
    }

    // ── Charger une intervention pour modification ────────────────
    function loadForEdit(id) {
        fetch(`/api/interventions/${id}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => { if (!r.ok) throw new Error('Erreur ' + r.status); return r.json(); })
        .then(data => {
            interventionIdInput.value = data.code_int;
            document.getElementById('date_int').value           = data.date_int?.slice(0, 10) ?? '';
            document.getElementById('note_int').value           = data.note_int ?? '';
            document.getElementById('code_user_client').value   = data.code_user_client ?? '';
            document.getElementById('code_user_techn').value    = data.code_user_techn ?? '';
            document.getElementById('code_comp').value          = data.code_comp ?? '';
            document.getElementById('commentaire_int').value    = data.commentaire_int ?? '';
            isEditing               = true;
            formTitle.textContent   = 'Modifier l\'Intervention #' + data.code_int;
            btnSubmit.innerHTML     = '<i class="fas fa-save"></i> Modifier';
            btnCancel.style.display = 'inline-block';
            form.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => alert('Erreur chargement : ' + err.message));
    }

    // ── Boutons Vider / Annuler ──────────────────────────────────
    btnClear.addEventListener('click',  e => { e.preventDefault(); clearForm(); });
    btnCancel.addEventListener('click', e => { e.preventDefault(); clearForm(); });

    // ── Soumission du formulaire ─────────────────────────────────
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const payload = {
            date_int:         document.getElementById('date_int').value,
            note_int:         document.getElementById('note_int').value || null,
            commentaire_int:  document.getElementById('commentaire_int').value,
            code_user_client: document.getElementById('code_user_client').value,
            code_user_techn:  document.getElementById('code_user_techn').value,
            code_comp:        document.getElementById('code_comp').value,
        };

        const url    = isEditing ? `/api/interventions/${interventionIdInput.value}` : '/api/interventions';
        const method = isEditing ? 'PUT' : 'POST';

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(r => { if (!r.ok) return r.json().then(e => { throw e; }); return r.json(); })
        .then(() => {
            alert(isEditing ? 'Intervention modifiée avec succès !' : 'Intervention ajoutée avec succès !');
            clearForm();
            refreshList();
        })
        .catch(err => alert('Erreur : ' + (err.message || JSON.stringify(err))));
    });

    // ── Délégation : Modifier ────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-edit-row');
        if (btn) loadForEdit(btn.getAttribute('data-id'));
    });

    // ── Délégation : Supprimer ───────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-row');
        if (btn) {
            interventionToDelete = btn.getAttribute('data-id');
            document.getElementById('deleteLabel').textContent = btn.getAttribute('data-label');
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    });

    // ── Confirmation suppression ─────────────────────────────────
    document.getElementById('confirmDelete').addEventListener('click', function () {
        if (!interventionToDelete) return;
        fetch(`/api/interventions/${interventionToDelete}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => { if (!r.ok) throw new Error('Erreur ' + r.status); return r.json(); })
        .then(() => {
            alert('Intervention supprimée avec succès !');
            refreshList();
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            interventionToDelete = null;
        })
        .catch(err => alert('Erreur suppression : ' + err.message));
    });

});
</script>
@endsection
