<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>
  @vite('resources/css/app.css')
</head>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Flip</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">


  <div id="sidebar" class="w-16 h-screen bg-gray-900 text-white flex flex-col transition-all duration-300">
    
    
    <button onclick="toggleSidebar()" class="p-4 focus:outline-none">
      ☰
    </button>

    
    <nav class="flex-1 mt-4">
      <ul class="space-y-2">
        <li class="flex items-center p-4 pt-2 hover:bg-gray-700 cursor-pointer gap-2">
          <span class="text-xl"><i class="ri-dashboard-fill"></i></span>
          <span class="ml-3 hidden sidebar-text">Dashboard</span>
        </li>
        <li class="flex items-center  p-4  hover:bg-gray-700 cursor-pointer ">
          <span class="text-xl"><i class="ri-chat-1-fill"></i></span>
          <span class="ml-3 hidden sidebar-text">Chat</span>
        </li>
        <li class="flex items-center p-4 hover:bg-gray-700 cursor-pointer">
          <span class="text-xl"><i class="ri-user-fill"></i></span>
          <span class="ml-3 hidden sidebar-text">Utilisateurs</span>
        </li>
        <li class="flex items-center p-4 hover:bg-gray-700 cursor-pointer">
          <span class="text-xl"><i class="ri-questionnaire-line"></i></span>
          <span class="ml-3 hidden sidebar-text">Requêtes</span>
        </li>
        <li class="flex items-center p-4 hover:bg-gray-700 cursor-pointer">
          <span class="text-xl"><i class="ri-settings-2-fill"></i></span>
          <span class="ml-3 hidden sidebar-text">Paramètres</span>
        </li>
        <li class="flex items-center p-4 hover:bg-gray-700 cursor-pointer">
          <span class="text-xl"><i class="ri-logout-circle-r-line"></i></span>
          <span class="ml-3 hidden sidebar-text">Déconnexion</span>
        </li>
      </ul>
    </nav>
  </div>

  
  <div class="flex-1 flex flex-col">
    
    
    <nav class="w-full bg-white shadow px-6 py-3 flex items-center justify-between">
      <h1 class="text-xl font-bold text-gray-700">Mon Dashboard</h1>
      <input type="text" class="w-1/3 px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-blue-200"placeholder="Rechercher..."> 
      
    </nav>


    <main class="p-6">
      <h2 class="text-2xl font-semibold mb-4">Bienvenue </h2>
    </main>
  </div>
  @yield('content')


  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById("sidebar");
      const texts = document.querySelectorAll(".sidebar-text");
      sidebar.classList.toggle("w-16");
      sidebar.classList.toggle("w-64");
      texts.forEach(t => t.classList.toggle("hidden"));
    }
  </script>

</body>
</html>
