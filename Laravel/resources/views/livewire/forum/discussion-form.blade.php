<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md border border-gray-200 p-6">
    <form wire:submit.prevent="submit" class="space-y-6">
        <!-- Header -->
        <div class="border-b border-gray-200 pb-4">
            <h1 class="text-2xl font-bold text-gray-900">
                {{ request()->routeIs('forum.discussions.create') ? 'Crear Discusión' : 'Editar Discusión' }}
            </h1>
        </div>

        <!-- Notificaciones -->
        @livewire('notifications')

        <!-- Formulario -->
        <div class="space-y-4">
            {{ $this->form }}
        </div>

        <!-- Botones de acción -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex space-x-3">
                <button type="submit" class="relative inline-flex items-center justify-center p-0.5 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-cyan-500 to-blue-500 group-hover:from-cyan-500 group-hover:to-blue-500 hover:text-white">
                <span class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white rounded-md group-hover:bg-transparent w-full">
                    {{ request()->routeIs('forum.discussions.create') ? 'Iniciar Discusión' : 'Guardar Cambios' }}
                </span>
                </button>
                <x-elements.link-button
                    href="{{ request()->routeIs('forum.discussions.create') ? route('forum.index') : route('forum.discussions.show', ['discussion' => $discussion->id]) }}"
                    type="danger">
                    <x-slot:text>Cancelar</x-slot:text>
                </x-elements.link-button>
            </div>
        </div>
    </form>
</div>
