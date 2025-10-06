<?php if (isset($_SESSION['livreur_id'])): ?>
  <script src="/urdesire1/assets/js/rsa_helper.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const livreurId = <?= json_encode($_SESSION['livreur_id']) ?>;
      const type = "livreur";

      const publicKey = localStorage.getItem("rsa_public_key_" + type);

      if (!publicKey && typeof ensureRSAKeysAndSend === "function") {
        console.log("🔐 Génération automatique de la clé RSA pour le livreur...");
        ensureRSAKeysAndSend(livreurId, type);
      } else {
        console.log("✅ Clé RSA déjà présente pour ce livreur");
      }
    });
  </script>
<?php endif; ?>
