
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('/image/453de85f-59ad-47aa-a4db-e0a80d975541.jpeg');
      background-size: cover;
      background-position: center;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.5);
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .form-container {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
      z-index: 1;
      position: relative;
      width: 300px;
      text-align: center;
    }

    .form-container input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .form-container button {
      width: 106%;
      padding: 10px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .form-container button:hover {
      background-color: #0056b3;
    }
    .message-box{
      position: absolute;
      top: 20%;
      background-color: purple;
      backdrop-filter: blur(3px);
      color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(255,255,255,0.3);
      font-size: 18px;
      display: none;
      animation: fadeln 1s ease-in-out;
      z-index: 2;
    }

  </style>
  <form method="POST" action="{{ route('doRegister') }}" onsubmit="AfficherMessage">
    @csrf
    @dump($errors)
  <div class="overlay"></div>
  <div class="form-container">
    <h2> s inscrire </h2>
    <input type="name" id="name" placeholder="Name" name="name" value="{{ old('name') }}" />
    <input type="email"  id="email" placeholder="Email" name="email" value="{{ old('email') }}" />
    <input type="password" id="password" placeholder="Mot de passe " name="password"/>
    <input type="password" id="password" placeholder="Mot de passe " name="password_again"/>
    <button onclick="connecter()"> Creer un compte </button>
  </div>
  <div id="message" class="message-box"> Bienvenue sur GLOTELHO </div>
  </form>
</body>
</html>
