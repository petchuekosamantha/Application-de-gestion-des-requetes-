<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
  @vite('resources/css/app.css')
</head>
<body class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-gray-800 text-white w-16 transition-all duration-300 h-full flex flex-col">
        <!-- Bouton hamburger -->
        <button id="toggle-btn" class="p-4 focus:outline-none">
            ☰
        </button>

        <!-- Menu -->
        <nav class="flex-1">
            <ul>
                <li>
                    <a href="/dashboard" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-dashboard-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-chat-1-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Chat</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('Index') }}" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-user-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Utilisateurs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('requests.index') }}" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-questionnaire-line"></i></span>
                        <span class="ml-3 hidden sidebar-text">Requêtes</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-settings-2-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Paramètres</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('do_login') }}" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-logout-circle-r-line"></i></span>
                        <span class="ml-3 hidden sidebar-text">Deconnexion</span>
                    </a>
                </li>

            </ul>
        </nav>
    </aside>

    <!-- Contenu principal -->
    <div class="flex-1 flex flex-col">
        <!-- Navbar -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Mon Dashboard</h1>
            <input type="text" placeholder="Rechercher..." class="border px-3 py-2 rounded w-1/3">
        </header>



        <!-- Zone dynamique -->
        <main class="p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <!-- Script toggle sidebar -->
    <script>
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("toggle-btn");
        const texts = document.querySelectorAll(".sidebar-text");

        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("w-16");
            sidebar.classList.toggle("w-64");
            texts.forEach(t => t.classList.toggle("hidden"));
        });
    </script>

</body>
</html>
