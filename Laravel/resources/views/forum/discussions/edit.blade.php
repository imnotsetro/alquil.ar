<x-layouts.app>
    <x-slot:title>
        Editar Discusión
    </x-slot:title>

    <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        <div class="max-w-7xl w-full mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center justify-center">
                <!-- Formulario -->
                <div class="order-2 lg:order-1 flex items-center justify-center">
                    <div class="w-full">
                        <livewire:customer.forum.edit-discussion-manage :discussion="$discussion" />
                    </div>
                </div>

                <!-- Imagen e información -->
                <div class="order-1 lg:order-2 flex items-center justify-center">
                    <div class="max-w-lg mx-auto">
                        <img
                            src="{{ asset('img/forum_discussion_default.png') }}"
                            alt="Imagen foro"
                            class="w-full h-auto max-h-[32rem] object-contain"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
