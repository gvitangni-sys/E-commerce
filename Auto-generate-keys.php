<script>
(async () => {
  const userId = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
  if (!userId) return;

  const existingPub = localStorage.getItem("client_" + userId + "_publicKey");
  const existingPriv = localStorage.getItem("rsa_private_key");

  if (!existingPub || !existingPriv) {
    const keyPair = await window.crypto.subtle.generateKey(
      { name: "RSA-OAEP", modulusLength: 2048, publicExponent: new Uint8Array([1, 0, 1]), hash: "SHA-256" },
      true,
      ["encrypt", "decrypt"]
    );

    const publicKey = await window.crypto.subtle.exportKey("spki", keyPair.publicKey);
    const privateKey = await window.crypto.subtle.exportKey("pkcs8", keyPair.privateKey);

    const pubPem = toPem(publicKey, "PUBLIC KEY");
    const privPem = toPem(privateKey, "PRIVATE KEY");

    localStorage.setItem("rsa_private_key", privPem);
    localStorage.setItem("rsa_public_key", pubPem);
    localStorage.setItem("client_" + userId + "_publicKey", pubPem);

    // Envoi au serveur
    await fetch("storePublicKey.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ user_id: userId, public_key: pubPem })
    });
  }

  function toPem(keyBuffer, label) {
    const binary = String.fromCharCode(...new Uint8Array(keyBuffer));
    const base64 = btoa(binary);
    const formatted = base64.match(/.{1,64}/g).join("\n");
    return `-----BEGIN ${label}-----\n${formatted}\n-----END ${label}-----`;
  }
})();
</script>
