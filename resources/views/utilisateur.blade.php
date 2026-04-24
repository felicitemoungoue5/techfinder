@extends('template')
@section('main')

    <div class="container mt-5">
        <h1 class="mb-4">Gestion des Utilisateurs</h1>

        @if($search)
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle"></i>
                Résultats de recherche pour : <strong>"{{ $search }}"</strong>
            </div>
        @endif

        <!-- Barre de recherche -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/web/utilisateurs" class="row g-3">
                    <div class="col-md-9">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input
                                type="text"
                                class="form-control"
                                name="search"
                                placeholder="Rechercher par nom, prénom, login ou téléphone..."
                                value="{{ $search ?? '' }}"
                            >
                        </div>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                        @if($search)
                            <a href="/web/utilisateurs" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des utilisateurs -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Liste des Utilisateurs</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="utilisateursTable">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">Code</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Login</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Sexe</th>
                            <th scope="col">Rôle</th>
                            <th scope="col">État</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="utilisateursTableBody">
                        @forelse($utilisateur_list as $utilisateur)
                            <tr data-id="{{ $utilisateur->code_user }}">
                                <td>{{ $utilisateur->code_user }}</td>
                                <td>{{ $utilisateur->nom_user }}</td>
                                <td>{{ $utilisateur->prenom_user }}</td>
                                <td>{{ $utilisateur->login_user }}</td>
                                <td>{{ $utilisateur->tel_user ?? '—' }}</td>
                                <td>{{ $utilisateur->sexe_user ?? '—' }}</td>
                                <td>
                                    <span class="badge
                                        @if($utilisateur->role_user === 'admin') bg-primary
                                        @elseif($utilisateur->role_user === 'technicien') bg-success
                                        @else bg-warning text-dark
                                        @endif">
                                        {{ ucfirst($utilisateur->role_user) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $utilisateur->etat_user === 'actif' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($utilisateur->etat_user) }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm me-2 btn-edit-row"
                                        data-id="{{ $utilisateur->code_user }}">
                                        <i class="fas fa-edit"></i> Modifier
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-row"
                                        data-id="{{ $utilisateur->code_user }}"
                                        data-nom="{{ $utilisateur->prenom_user }} {{ $utilisateur->nom_user }}">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Aucun utilisateur trouvé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($utilisateur_list->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Affichage de {{ $utilisateur_list->firstItem() }} à {{ $utilisateur_list->lastItem() }}
                            sur {{ $utilisateur_list->total() }} utilisateurs
                        </small>
                        {{ $utilisateur_list->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Formulaire d'ajout/modification -->
        <div class="card">
            <div class="card-header">
                <h5 id="formTitle">Ajouter un Utilisateur</h5>
            </div>
            <div class="card-body">
                <form id="utilisateurForm">
                    <input type="hidden" id="utilisateurId" name="utilisateurId" value="">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="code_user" class="form-label">Code utilisateur *</label>
                            <input type="text" class="form-control" id="code_user" name="code_user"
                                placeholder="Ex: USR-001" required>
                            <div id="codeHint" class="form-text">Requis uniquement lors de la création.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="login_user" class="form-label">Login *</label>
                            <input type="text" class="form-control" id="login_user" name="login_user"
                                placeholder="Ex: jdupont" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom_user" class="form-label">Nom *</label>
                            <input type="text" class="form-control" id="nom_user" name="nom_user"
                                placeholder="Ex: Dupont" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom_user" class="form-label">Prénom *</label>
                            <input type="text" class="form-control" id="prenom_user" name="prenom_user"
                                placeholder="Ex: Jean" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tel_user" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="tel_user" name="tel_user"
                                placeholder="Ex: +237 6XX XXX XXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sexe_user" class="form-label">Sexe</label>
                            <select class="form-select" id="sexe_user" name="sexe_user">
                                <option value="">— Choisir —</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="role_user" class="form-label">Rôle *</label>
                            <select class="form-select" id="role_user" name="role_user" required>
                                <option value="">— Choisir —</option>
                                <option value="admin">Admin</option>
                                <option value="technicien">Technicien</option>
                                <option value="utilisateur">Utilisateur</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="etat_user" class="form-label">État *</label>
                            <select class="form-select" id="etat_user" name="etat_user" required>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_user" class="form-label">
                            Mot de passe
                            <span id="passwordHint" class="text-muted fw-normal" style="display:none;">
                                — laisser vide pour ne pas modifier
                            </span>
                        </label>
                        <input type="password" class="form-control" id="password_user" name="password_user"
                            placeholder="••••••••">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                        <button type="button" class="btn btn-secondary" id="btnClear">
                            <i class="fas fa-eraser"></i> Vider
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnCancel" style="display: none;">
                            <i class="fas fa-times"></i> Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation pour la suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Êtes-vous sûr de vouloir supprimer l'utilisateur
                    <strong id="deleteUserName"></strong> ?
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

    const form               = document.getElementById('utilisateurForm');
    const formTitle          = document.getElementById('formTitle');
    const btnSubmit          = document.getElementById('btnSubmit');
    const btnClear           = document.getElementById('btnClear');
    const btnCancel          = document.getElementById('btnCancel');
    const utilisateurIdInput = document.getElementById('utilisateurId');
    const codeInput          = document.getElementById('code_user');
    const loginInput         = document.getElementById('login_user');
    const nomInput           = document.getElementById('nom_user');
    const prenomInput        = document.getElementById('prenom_user');
    const telInput           = document.getElementById('tel_user');
    const sexeInput          = document.getElementById('sexe_user');
    const roleInput          = document.getElementById('role_user');
    const etatInput          = document.getElementById('etat_user');
    const passwordInput      = document.getElementById('password_user');
    const passwordHint       = document.getElementById('passwordHint');
    const tableBody          = document.getElementById('utilisateursTableBody'); // ✅ UNE SEULE fois
    const csrfToken          = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    let isEditing            = false;
    let utilisateurToDelete  = null;

    // ── Recherche en temps réel ──────────────────────────────────
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            tableBody.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                let found = false;
                for (let i = 0; i < cells.length - 1; i++) {
                    if (cells[i].textContent.toLowerCase().includes(term)) {
                        found = true; break;
                    }
                }
                row.style.display = found ? '' : 'none';
            });
        });
    }

    // ── Vider le formulaire ──────────────────────────────────────
    function clearForm() {
        form.reset();
        utilisateurIdInput.value   = '';
        isEditing                  = false;
        codeInput.disabled         = false;
        passwordHint.style.display = 'none';
        formTitle.textContent      = 'Ajouter un Utilisateur';
        btnSubmit.innerHTML        = '<i class="fas fa-plus"></i> Ajouter';
        btnCancel.style.display    = 'none';
    }

    // ── Badges ──────────────────────────────────────────────────
    function roleBadge(role) {
        const map = { admin: 'bg-primary', technicien: 'bg-success', utilisateur: 'bg-warning text-dark' };
        const cls = map[role] || 'bg-secondary';
        return `<span class="badge ${cls}">${role.charAt(0).toUpperCase() + role.slice(1)}</span>`;
    }

    function etatBadge(etat) {
        const cls = etat === 'actif' ? 'bg-success' : 'bg-danger';
        return `<span class="badge ${cls}">${etat.charAt(0).toUpperCase() + etat.slice(1)}</span>`;
    }

    // ── Charger un utilisateur pour modification ─────────────────
    function loadUtilisateurForEdit(id) {
        fetch(`/api/utilisateurs/${id}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => { if (!r.ok) throw new Error('Erreur ' + r.status); return r.json(); })
        .then(data => {
            utilisateurIdInput.value   = data.code_user;
            codeInput.value            = data.code_user;
            codeInput.disabled         = true;
            loginInput.value           = data.login_user;
            nomInput.value             = data.nom_user;
            prenomInput.value          = data.prenom_user;
            telInput.value             = data.tel_user   ?? '';
            sexeInput.value            = data.sexe_user  ?? '';
            roleInput.value            = data.role_user;
            etatInput.value            = data.etat_user;
            passwordInput.value        = '';
            isEditing                  = true;
            passwordHint.style.display = 'inline';
            formTitle.textContent      = "Modifier l'Utilisateur";
            btnSubmit.innerHTML        = '<i class="fas fa-save"></i> Modifier';
            btnCancel.style.display    = 'inline-block';
            form.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => alert('Erreur chargement : ' + err.message));
    }

    // ── Rafraîchir la liste ──────────────────────────────────────
    function refreshUtilisateurList() {
        fetch('/api/utilisateurs', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(data => {
            tableBody.innerHTML = '';
            if (!data.length) {
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center">Aucun utilisateur trouvé</td></tr>';
                return;
            }
            data.forEach(u => {
                const row = document.createElement('tr');
                row.setAttribute('data-id', u.code_user);
                row.innerHTML = `
                    <td>${u.code_user}</td>
                    <td>${u.nom_user}</td>
                    <td>${u.prenom_user}</td>
                    <td>${u.login_user}</td>
                    <td>${u.tel_user ?? '—'}</td>
                    <td>${u.sexe_user ?? '—'}</td>
                    <td>${roleBadge(u.role_user)}</td>
                    <td>${etatBadge(u.etat_user)}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2 btn-edit-row" data-id="${u.code_user}">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button class="btn btn-danger btn-sm btn-delete-row"
                            data-id="${u.code_user}"
                            data-nom="${u.prenom_user} ${u.nom_user}">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>`;
                tableBody.appendChild(row);
            });
        })
        .catch(err => console.error('Refresh error:', err));
    }

    // ── Boutons Vider / Annuler ──────────────────────────────────
    btnClear.addEventListener('click',  e => { e.preventDefault(); clearForm(); });
    btnCancel.addEventListener('click', e => { e.preventDefault(); clearForm(); });

    // ── Soumission du formulaire ─────────────────────────────────
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const payload = {
            login_user:  loginInput.value,
            nom_user:    nomInput.value,
            prenom_user: prenomInput.value,
            tel_user:    telInput.value,
            sexe_user:   sexeInput.value,
            role_user:   roleInput.value,
            etat_user:   etatInput.value,
        };
        if (!isEditing) payload.code_user = codeInput.value;
        if (passwordInput.value.trim()) payload.password_user = passwordInput.value;

        const url    = isEditing ? `/api/utilisateurs/${utilisateurIdInput.value}` : '/api/utilisateurs';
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
            alert(isEditing ? 'Utilisateur modifié avec succès !' : 'Utilisateur ajouté avec succès !');
            clearForm();
            refreshUtilisateurList();
        })
        .catch(err => {
            const msg = err.message || JSON.stringify(err);
            alert('Erreur : ' + msg);
        });
    });

    // ── Délégation : Modifier ────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-edit-row');
        if (btn) loadUtilisateurForEdit(btn.getAttribute('data-id'));
    });

    // ── Délégation : Supprimer ───────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-row');
        if (btn) {
            utilisateurToDelete = btn.getAttribute('data-id');
            document.getElementById('deleteUserName').textContent = btn.getAttribute('data-nom') || utilisateurToDelete;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    });

    // ── Confirmation suppression ─────────────────────────────────
    document.getElementById('confirmDelete').addEventListener('click', function () {
        if (!utilisateurToDelete) return;
        fetch(`/api/utilisateurs/${utilisateurToDelete}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        })
        .then(r => { if (!r.ok) throw new Error('Erreur ' + r.status); return r.json(); })
        .then(() => {
            alert('Utilisateur supprimé avec succès !');
            refreshUtilisateurList();
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            utilisateurToDelete = null;
        })
        .catch(err => alert('Erreur suppression : ' + err.message));
    });

});
</script>
@endsection
