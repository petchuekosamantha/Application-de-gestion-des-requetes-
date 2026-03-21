<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
  @vite('resources/css/app.css')

    <script
        defer
        src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js">
    </script>
</head>
<body class="flex h-screen bg-gray-100">
    <aside id="sidebar" class="bg-gray-800 text-white w-16 transition-all duration-300 h-full flex flex-col">
        <button id="toggle-btn" class="p-4 focus:outline-none">
            +
        </button>
        <nav class="flex-1">
            <ul>
                <li>
                    <a href="/dashboard" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-dashboard-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ 'chat.show' }}" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-chat-1-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Chat</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('users.index') }}" class="flex items-center py-3 px-4 hover:bg-gray-700">
                        <span class="text-xl"><i class="ri-user-fill"></i></span>
                        <span class="ml-3 hidden sidebar-text">Utilisateurs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('requests.index') }}"class="flex items-center py-3 px-4 hover:bg-gray-700">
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

    @yield('content')
   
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
