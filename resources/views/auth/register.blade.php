<x-layout>
    <x-slot:heading>
        Создание профиля
    </x-slot:heading>

    <form method="POST" action="/register">
        @csrf

        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                <div class="grid grid-cols-1 gap-x-6 gap-y-8">
                    <x-form-field>
                        <x-form-label for="login">Ваш логин</x-form-label>

                        <div class="mt-2">
                            <x-form-input
                                id="login"
                                name="login"
                                :value="old('login')"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="login"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="name">Ваше имя</x-form-label>

                        <div class="mt-2">
                            <x-form-input
                                id="name"
                                name="name"
                                :value="old('name')"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="name"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password">Ваш пароль</x-form-label>

                        <div class="mt-2">
                            <x-form-input
                                id="password"
                                name="password"
                                :value="old('password')"
                                type="password"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="password"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password_confirmation">Повторите пароль</x-form-label>

                        <div class="mt-2">
                            <x-form-input
                                id="password_confirmation"
                                name="password_confirmation"
                                :value="old('password_confirmation')"
                                type="password"
                                required
                            >
                            </x-form-input>

                            <x-form-error for="password_confirmation"></x-form-error>
                        </div>
                    </x-form-field>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <x-form-button href="/tracker">
                Отмена
            </x-form-button>

            <x-form-button-primary>Создать профиль</x-form-button-primary>
        </div>
    </form>
</x-layout>
