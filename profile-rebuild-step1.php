
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Profil utilisateur (version reconstruite)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { padding: 2rem; }
    .tab-content > .tab-pane { padding-top: 1rem; }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="mb-4">Dashboard Utilisateur</h2>

    <!-- Nav tabs -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab">Profil</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="commandes-tab" data-bs-toggle="tab" data-bs-target="#commandes" type="button" role="tab">Commandes</button>
      </li>
    </ul>

    <!-- Tab panes -->
    <div class="tab-content mt-3">
      <div class="tab-pane fade show active" id="profil" role="tabpanel">
        <p>Bienvenue dans votre espace profil.</p>
      </div>
      <div class="tab-pane fade" id="commandes" role="tabpanel">
        <p>Voici la liste de vos commandes.</p>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    console.log("✅ Bootstrap & JS actif.");
    document.querySelectorAll(".nav-link").forEach(btn => {
      btn.addEventListener("click", () => {
        console.log("🟢 Onglet cliqué :", btn.id);
      });
    });
  </script>
</body>
</html>
