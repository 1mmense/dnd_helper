@props([
    'confirm_message' => 'Подтвердите действие'
])

<div class="flex items-center">
    <x-form-button onclick="return confirm('{{ $confirm_message }}')"
        class="text-red-500!"
    >
        {{ $slot }}
    </x-form-button>
</div>
