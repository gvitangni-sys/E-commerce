async function ensureRSAKeysAndSend(userId, userType = "client") {
  if (!userId) return;

  let publicKey = localStorage.getItem("rsa_public_key_" + userType);
  let privateKey = localStorage.getItem("rsa_private_key_" + userType);

  if (!publicKey || !privateKey) {
    const keyPair = await window.crypto.subtle.generateKey(
      {
        name: "RSA-OAEP",
        modulusLength: 2048,
        publicExponent: new Uint8Array([1, 0, 1]),
        hash: "SHA-256"
      },
      true,
      ["encrypt", "decrypt"]
    );

    const exportedPub = await window.crypto.subtle.exportKey("spki", keyPair.publicKey);
    const exportedPriv = await window.crypto.subtle.exportKey("pkcs8", keyPair.privateKey);

    publicKey = btoa(String.fromCharCode(...new Uint8Array(exportedPub)));
    privateKey = btoa(String.fromCharCode(...new Uint8Array(exportedPriv)));

    localStorage.setItem("rsa_public_key_" + userType, publicKey);
    localStorage.setItem("rsa_private_key_" + userType, privateKey);
  }

  // Envoi de la clé au backend
  fetch("storePublicKey.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      user_id: userId,
      public_key: publicKey,
      user_type: userType
    })
  })
  .then(res => res.json())
  .then(data => {
    if (!data.success) {
      console.error("Erreur RSA :", data.error);
    }
  });
}
