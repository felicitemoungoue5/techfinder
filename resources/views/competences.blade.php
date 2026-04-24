@extends('template')
@section('main')

    <div class="container mt-5">
        <h1 class="mb-4">Gestion des Compétences</h1>

        <!-- Liste des compétences -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Liste des Compétences</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="competencesTable">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">Code</th>
                            <th scope="col">Label</th>
                            <th scope="col">Description</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="competencesTableBody">
                        @forelse($competence_list as $competence)
                            <tr data-id="{{ $competence->code_comp }}">
                                <td>{{ $competence->code_comp }}</td>
                                <td>{{ $competence->label_comp }}</td>
                                <td>{{ $competence->description_comp }}</td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm me-2 btn-edit-row" data-id="{{ $competence->code_comp }}">
                                        <i class="fas fa-edit"></i> Modifier
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-row" data-id="{{ $competence->code_comp }}">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucune compétence trouvée</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        </table>

                @if ($competence_list->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Affichage de {{ $competence_list->firstItem() }} à {{ $competence_list->lastItem() }}
                            sur {{ $competence_list->total() }} compétences
                        </small>
                        {{ $competence_list->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>



        <!-- Formulaire d'ajout/modification -->
        <div class="card">
            <div class="card-header">
                <h5 id="formTitle">Ajouter une Compétence</h5>
            </div>
            <div class="card-body">
                <form id="competenceForm">
                    <input type="hidden" id="competenceId" name="competenceId" value="">

                    <div class="mb-3">
                        <label for="label_comp" class="form-label">Nom de la compétence *</label>
                        <input type="text" class="form-control" id="label_comp" name="label_comp" placeholder="Ex: Développement Web" required>
                    </div>

                    <div class="mb-3">
                        <label for="description_comp" class="form-label">Description</label>
                        <textarea class="form-control" id="description_comp" name="description_comp" rows="3" placeholder="Décrivez votre compétence ici..."></textarea>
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
                    Êtes-vous sûr de vouloir supprimer cette compétence ?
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
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('competenceForm');
                const formTitle = document.getElementById('formTitle');
                const btnSubmit = document.getElementById('btnSubmit');
                const btnClear = document.getElementById('btnClear');
                const btnCancel = document.getElementById('btnCancel');
                const competenceIdInput = document.getElementById('competenceId');
                const labelInput = document.getElementById('label_comp');
                const descriptionInput = document.getElementById('description_comp');
                const tableBody = document.getElementById('competencesTableBody');
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                let isEditing = false;
                let competenceToDelete = null;

                // Fonction pour vider le formulaire
                function clearForm() {
                    form.reset();
                    competenceIdInput.value = '';
                    isEditing = false;
                    formTitle.textContent = 'Ajouter une Compétence';
                    btnSubmit.innerHTML = '<i class="fas fa-plus"></i> Ajouter';
                    btnCancel.style.display = 'none';
                }

                // Fonction pour charger les données dans le formulaire pour modification
                function loadCompetenceForEdit(id) {
                    console.log('Chargement de la compétence ID:', id);
                    fetch(`/api/competences/${id}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .then(response => {
                        console.log('Réponse:', response.status);
                        if (!response.ok) throw new Error('Erreur réseau');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Données reçues:', data);
                        competenceIdInput.value = data.code_comp;
                        labelInput.value = data.label_comp;
                        descriptionInput.value = data.description_comp || '';
                        isEditing = true;
                        formTitle.textContent = 'Modifier la Compétence';
                        btnSubmit.innerHTML = '<i class="fas fa-save"></i> Modifier';
                        btnCancel.style.display = 'inline-block';
                        labelInput.focus();
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Erreur lors du chargement de la compétence');
                    });
                }

                // Fonction pour rafraîchir la liste des compétences
                function refreshCompetenceList() {
                    fetch('/api/competences', {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Compétences rafraîchies:', data);
                        tableBody.innerHTML = '';

                        if (data.length === 0) {
                            tableBody.innerHTML = '<tr><td colspan="4" class="text-center">Aucune compétence trouvée</td></tr>';
                        } else {
                            data.forEach(competence => {
                                const row = document.createElement('tr');
                                row.setAttribute('data-id', competence.code_comp);
                                row.innerHTML = `
                                    <td>${competence.code_comp}</td>
                                    <td>${competence.label_comp}</td>
                                    <td>${competence.description_comp || ''}</td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm me-2 btn-edit-row" data-id="${competence.code_comp}">
                                            <i class="fas fa-edit"></i> Modifier
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm btn-delete-row" data-id="${competence.code_comp}">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </td>
                                `;
                                tableBody.appendChild(row);
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors du rafraîchissement:', error);
                    });
                }

                // Bouton "Vider"
                btnClear.addEventListener('click', function(e) {
                    e.preventDefault();
                    clearForm();
                });

                // Bouton "Annuler"
                btnCancel.addEventListener('click', function(e) {
                    e.preventDefault();
                    clearForm();
                });

                // Soumission du formulaire
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const data = {
                        label_comp: labelInput.value,
                        description_comp: descriptionInput.value
                    };

                    const url = isEditing ? `/api/competences/${competenceIdInput.value}` : '/api/competences';
                    const method = isEditing ? 'PUT' : 'POST';

                    console.log('Envoi de la requête:', method, url, data);

                    fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => {
                        console.log('Réponse reçue:', response.status);
                        if (!response.ok) throw new Error('Erreur réseau');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Résultat:', data);
                        alert(isEditing ? 'Compétence modifiée avec succès!' : 'Compétence ajoutée avec succès!');
                        clearForm();
                        refreshCompetenceList();
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Une erreur est survenue: ' + error.message);
                    });
                });

                // Boutons "Modifier" dans la table
                document.addEventListener('click', function(e) {
                    if (e.target.closest('.btn-edit-row')) {
                        const button = e.target.closest('.btn-edit-row');
                        const id = button.getAttribute('data-id');
                        console.log('Bouton modifier cliqué pour ID:', id);
                        loadCompetenceForEdit(id);
                    }
                });

                // Boutons "Supprimer" dans la table
                document.addEventListener('click', function(e) {
                    if (e.target.closest('.btn-delete-row')) {
                        const button = e.target.closest('.btn-delete-row');
                        competenceToDelete = button.getAttribute('data-id');
                        console.log('Bouton supprimer cliqué pour ID:', competenceToDelete);
                        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                        deleteModal.show();
                    }
                });

                // Confirmation de suppression
                document.getElementById('confirmDelete').addEventListener('click', function() {
                    if (competenceToDelete) {
                        console.log('Suppression de la compétence ID:', competenceToDelete);
                        fetch(`/api/competences/${competenceToDelete}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            console.log('Réponse suppression:', response.status);
                            if (!response.ok) throw new Error('Erreur réseau');
                            return response.json();
                        })
                        .then(data => {
                            console.log('Suppression réussie:', data);
                            alert('Compétence supprimée avec succès!');
                            refreshCompetenceList();

                            const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
                            deleteModal.hide();
                            competenceToDelete = null;
                        })
                        .catch(error => {
                            console.error('Erreur suppression:', error);
                            alert('Erreur lors de la suppression: ' + error.message);
                        });
                    }
                });
            });
    </script>
@endsection
