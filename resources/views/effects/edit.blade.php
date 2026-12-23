<x-layout>
    <x-slot:heading>
        Редактирование эффекта: {{ $effect->name }}
    </x-slot:heading>

    <form method="POST" action="/effects/{{ $effect->id }}">
        @csrf
        @method('PATCH')

        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8">
                    <x-form-field>
                        <x-form-label for="name">Название</x-form-label>
                        <div class="mt-2">
                            <x-form-input
                                id="name"
                                name="name"
                                value="{{ $effect->name }}"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="name"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="color">Цвет</x-form-label>
                        <div class="mt-2">
                            <x-form-input
                                id="color"
                                name="color"
                                value="{{ $effect->color }}"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="color"></x-form-error>
                        </div>
                    </x-form-field>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-x-6">
            <div class="flex items-center">
                <x-form-button-danger form="delete_form" confirm_message="Удалить эффект {{ $effect->name }}?">Удалить</x-form-button-danger>
            </div>

            <div class="flex items-center gap-x-6">
                <x-form-button href="/effects">Отмена</x-form-button>

                <x-form-button-primary>Сохранить</x-form-button-primary>
            </div>
        </div>
    </form>

    <form
        id="delete_form"
        class="hidden"
        method="POST"
        action="/effects/{{ $effect->id }}"
    >
        @csrf
        @method('DELETE')
    </form>
</x-layout>
