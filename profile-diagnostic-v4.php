
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Test JS Minimal</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"
          onload="console.log('✔️ jQuery chargé')"
          onerror="console.error('❌ jQuery introuvable')"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
          onload="console.log('✔️ Bootstrap chargé')"
          onerror="console.error('❌ Bootstrap introuvable')"></script>
  <script>
    console.log("💡 Test JS minimal actif");
    document.addEventListener("DOMContentLoaded", function () {
      console.log("✅ DOM chargé");
    });
  </script>
</head>
<body class="p-4">
  <h1>Test JS</h1>
  <button id="test-btn" class="btn btn-primary">Clique-moi</button>

  <script>
    document.getElementById("test-btn").addEventListener("click", function () {
      alert("✅ Le bouton fonctionne !");
    });
  </script>
</body>
</html>
