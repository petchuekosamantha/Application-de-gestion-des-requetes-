<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Soumission de Requête - Gloteloup</title>
  <style>
    body {
        margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background: url('background.jpg') no-repeat center center fixed;
  background-size: cover;
  backdrop-filter: blur(5px);
}

.container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

.form-card {
  background: rgba(255, 255, 255, 0.9);
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  max-width: 400px;
  width: 100%;
}

h2 {
  text-align: center;
  color: #2c3e50;
    margin-bottom: 20px;
}

label {
  display: block;
  margin-top: 15px;
  color: #333;
  font-weight: 500;
}

select, textarea {
  width: 100%;
  padding: 12px;
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
}

textarea {
  resize: vertical;
  min-height: 100px;
}

button {
  margin-top: 20px;
  width: 100%;
  padding: 12px;
    background-color: #1abc9c;
  border: none;
  color: white;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  transition:  0.3s ease;
}

button:hover {
  background-color: #16a085;
}

  </style>
</head>
<body>

  <div class="container">
    <form action="traitement.php" method="POST" class="form-card">
      <h2>Soumettre une requête</h2>

      <label for="type">Type de requête</label>
      <select name="type" required>
       <option value="">Type de requête</option>
       <option value="IT">IT</option>
       <option value="RH">Ressources Humaines</option>
       <option value="Finance">Finance</option>
      </select>

      <label for="message">Votre requête</label>
      <textarea id="message" name="message" placeholder="Décrivez votre requête ici..." required></textarea>

      <button type="submit">Envoyer</button>
    </form>
  </div>


</body>
</html>


      