<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Rice Menu Management System') }}
            </h2>

            <x-primary-button>
                {{ __('Add New Rice') }}
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-12 p-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">{{ __('Rice List') }}</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                        <div class="p-6">
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                                <img src="/image/Jasmine_Rice.webp" alt="jasmine rice" class="w-full h-64 object-cover">
                            </div>

                            <div class="mt-6 space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Rice Name</p>
                                    <p class="text-lg font-semibold text-gray-900">Jasmine Rice</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Price per kg</p>
                                    <p class="text-lg font-semibold text-green-700">₱50.00</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Stock</p>
                                    <p class="text-lg font-semibold text-gray-900">50 sacks</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Description</p>
                                    <p class="text-gray-700 leading-6">
                                        Jasmine rice is a popular variety of long-grain rice known for
                                        its fragrant aroma and delicate flavor.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                        <div class="p-6">
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                                <img src="/image/Jasmine_Rice.webp" alt="jasmine rice" class="w-full h-64 object-cover">
                            </div>

                            <div class="mt-6 space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Rice Name</p>
                                    <p class="text-lg font-semibold text-gray-900">Jasmine Rice</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Price per kg</p>
                                    <p class="text-lg font-semibold text-green-700">₱50.00</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Stock</p>
                                    <p class="text-lg font-semibold text-gray-900">50 sacks</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Description</p>
                                    <p class="text-gray-700 leading-6">
                                        Jasmine rice is a popular variety of long-grain rice known for
                                        its fragrant aroma and delicate flavor.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-200">
                        <div class="p-6">
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                                <img src="/image/Jasmine_Rice.webp" alt="jasmine rice" class="w-full h-64 object-cover">
                            </div>

                            <div class="mt-6 space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Rice Name</p>
                                    <p class="text-lg font-semibold text-gray-900">Jasmine Rice</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Price per kg</p>
                                    <p class="text-lg font-semibold text-green-700">₱50.00</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Stock</p>
                                    <p class="text-lg font-semibold text-gray-900">50 sacks</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Description</p>
                                    <p class="text-gray-700 leading-6">
                                        Jasmine rice is a popular variety of long-grain rice known for
                                        its fragrant aroma and delicate flavor.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
