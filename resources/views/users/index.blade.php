@extends('layouts.app')

@section('title', 'Utilisateur')
@section('content')
<div class="flex-1 flex flex-col" x-data="itemModal()">
    <div class="w-full bg-white border-b border-gray-200">
        <div class="mx-auto px-6 py-4">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-xl font-semibold text-gray-900">
                    Utilisateurs
                </h1>
                <div class="flex items-center gap-3">
                    <input
                        type="text"
                        placeholder="Recherche"
                        class="pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-md
                        focus:outline-none focus:ring-2 focus:ring-indigo-500"/>

                    <div class="p-">
                        <!-- Bouton Nouvel Utilisateur -->
                        <button @click="openCreate()"
                                class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                            Nouvel utilisateur
                        </button>

                        <!-- POPUP -->
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="flex items-center justify-between mb-2 mt-6 ml-6 mr-6" >
        <select class="bg-gray-600 text-white px-4 py-2 rounded">
            <option selected>All</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <div class="flex gap-2">
            <button class= "bg-gray-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Date Range
            </button>

            <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Filter
            </button>
        </div>
    </div>
    <div class="overflow-y-auto mt-6 ml-6 mr-6">   
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                #
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Nom
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Statut
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Actions
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                role
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">
                        @php
                            $count = 0
                        @endphp
                        @forelse ($users as $user)
                            @php
                                $count++
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $count }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-4 py-0.5
                                        rounded-full text-xs font-medium
                                        bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                </td>
                                
                                
                                <td class="px-6 py-4 text-sm">
                                    <button
                                        @click="openEdit({{ $user->toJson() }})"
                                        class="text-blue-600"
                                    >
                                        Éditer
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $user->roles }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Aucun utilisateur trouvé
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            {{-- <div class="px-6 py-4 bg-gray-50">
                {{ $users->links() }}
            </div> --}}
        </div>
    </div>

    <div id="modal" x-show="open" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6 relative">

            <!-- Titre -->
            <h2 class="text-lg font-bold mb-4" x-text="title"></h2>

            <!-- Formulaire -->
            <form :action="action" method="POST" class="space-y-4">
                @csrf
                <template x-if="mode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Email</label>
                    <input type="email" name="email" x-model="form.email" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nom</label>
                    <input type="text" name="name" x-model="form.name" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700"> Role </label>
                    <select name="roles" class="mt-1 block w-full border rounded">
                        <option value="user"> Utilisateur </option>
                        <option value="ADMIN"> Admin </option>
                        <option value="SUPER_ADMIN"> super admin </option>
                    </select>
                </div>

                <!-- Bouton Créer -->
                <div class="flex justify-end gap-3 mt-4">
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                        Enregistrer
                    </button>
                </div>
            </form>

            <!-- Bouton fermer en haut à droite -->
            <button @click="close()"
                    class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
                ✕
            </button>

        </div>
    </div>

</div>
@endsection


<script>
function itemModal() {
    return {
        open: false,
        mode: 'create',
        title: '',
        action: '',
        form: {
            email: '',
            name: ''
        },

        openCreate() {
            this.mode = 'create'
            this.title = 'Créer un élément'
            this.action = '{{ route("users.store") }}'
            this.form = { email: '', name: '', roles: '' }
            this.open = true
        },

        openEdit(item) {
            this.mode = 'edit'
            this.title = 'Modifier l’élément'
            this.action = `/users/${item.id}`
            this.form = {
                email: item.email,
                name: item.name
            }
            this.open = true
        },

        close() {
            this.open = false
        }
    }
}
</script>