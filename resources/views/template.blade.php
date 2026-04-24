

<!DOCTYPE html>
<html >
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Techfinder</title>
        {{-- Charge Bootstrap via Vite --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body>
        <div class="container text-center mt-5" align="center">
            <nav class="nav nav-pills nav-justified">
                <a class="nav-link" aria-current="page" href="/web/competences">
                    <i class="fas fa-briefcase"></i> &nbsp; Competences</a>
                <a class="nav-link" href="/web/utilisateurs">
                    <i class="fas fa-users"></i> &nbsp; Utilisateurs</a>
                <a class="nav-link" href="/web/interventions">
                    <i class="fas fa-wrench"></i> &nbsp; Interventions</a>
                <a class="nav-link" href="/web/user-competence">
                    <i class="fas fa-user-check"></i> &nbsp; User-Competence</a>
                <a class="nav-link" href="#"></a>
                <a class="btn btn-primary" href="/web/connexion">
                    <i class="fas fa-sign-in"></i> &nbsp; Connexion</a>
            </nav>
        </div>

        @yield('main')

        <footer>
                <div class="text-center mt-5">
                    <p>&copy; 2026 Techfinder. Tous droits réservés.</p>
                </div>
        </footer>

        @yield('scripts')

          <script>
             // Conteneur Toast (injecté une seule fois dans le DOM)
                document.body.insertAdjacentHTML('beforeend', `
                <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
                    <div id="appToast" class="toast align-items-center border-0 shadow" role="alert">
                         <div class="d-flex">
                             <div class="toast-body d-flex align-items-center gap-2">
                                <i id="toastIcon" class="me-1"></i>
                                <span id="toastText"></span>
                             </div>
                             <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                         </div>
                     </div>
                 </div>
           `);

            // Remplacement silencieux de alert() natif
               window.alert = function(message) {
                 const toast = document.getElementById('appToast');
                 const text  = document.getElementById('toastText');
                 const icon  = document.getElementById('toastIcon');

            // Détection automatique du type selon le contenu du message
                    let type = 'info';
                    const msg = message.toLowerCase();
                        if (msg.includes('succès') || msg.includes('success'))      type = 'success';
                        else if (msg.includes('erreur') || msg.includes('error'))   type = 'error';
                        else if (msg.includes('supprim'))                           type = 'success';
                        else if (msg.includes('attention') || msg.includes('avert')) type = 'warning';

                    const config = {
                        success: { bg: 'bg-success text-white', icon: 'fas fa-check-circle' },
                        error:   { bg: 'bg-danger text-white',  icon: 'fas fa-times-circle' },
                        warning: { bg: 'bg-warning text-dark',  icon: 'fas fa-exclamation-triangle' },
                        info:    { bg: 'bg-info text-white',    icon: 'fas fa-info-circle' },
                    };

                    const { bg, iconClass } = { bg: config[type].bg, iconClass: config[type].icon };

                    toast.className = `toast align-items-center border-0 shadow ${bg}`;
                    icon.className  = `${iconClass} me-1`;
                    text.textContent = message;

                    const bsToast = new bootstrap.Toast(toast, { delay: 3500 });
                    bsToast.show();

                    if (type === 'success') {
                        const originalFetch = window.fetch;

                        window.fetch = function(...args) {
                                const url = typeof args[0] === 'string' ? args[0] : '';
                                const method = (args[1]?.method || 'GET').toUpperCase();

                                if (url.includes('/api/competences') && method === 'GET') {
                                    return new Promise(() => {});
                                }
                                return originalFetch.apply(this, args);
                        };

                        toast.addEventListener('hidden.bs.toast', function handler() {
                            toast.removeEventListener('hidden.bs.toast', handler);
                            window.fetch = originalFetch;
                            window.location.reload();
                        });
                    }
                };
        </script>


    </body>
</html>
