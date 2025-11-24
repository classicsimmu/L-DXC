<x-app-layout>
    <div class="p-6 text-gray-900">
        <h1 class="text-2xl font-bold mb-4">Profile Page</h1>
        <p>Welcome, {{ auth()->user()->name }}!</p>
    </div>
</x-app-layout>
