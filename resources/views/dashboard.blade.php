<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-stone-50 leading-tight">
            <p>piDSS - Making your solar panel system decision easier.</p>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                <div><a href="{{ url('/item') }}">Click to list items in piDSS</a></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
