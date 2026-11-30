<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <ul>
                        <li>Name: {{ $product->name }}</li>
                        <li>User ID: {{ $product->user_id }}</li>
                        <li>User: {{ $product->user->email }}</li>
                        <li>Description: {{ $product->description }}</li>
                        <li>Price: {{ $product->price }}</li>
                        <li>Created at: {{ $product->created_at }}</li>
                        <li>Updated at: {{ $product->updated_at }}</li>
                        <li>Deleted at: {{ $product->deleted_at }}</li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
