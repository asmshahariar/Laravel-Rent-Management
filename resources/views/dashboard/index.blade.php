<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-600 mt-2">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <div class="flex space-x-4">
                    @if(Auth::user()->isOwner())
                        <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition duration-200">
                            Add Property
                        </a>
                    @endif
                    <a href="{{ route('properties.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-md hover:bg-gray-700 transition duration-200">
                        Browse Properties
                    </a>
                </div>
            </div>
        </div>

        @if(Auth::user()->isTenant())
            @include('dashboard.tenant')
        @elseif(Auth::user()->isOwner())
            @include('dashboard.owner')
        @elseif(Auth::user()->isAdmin())
            @include('dashboard.admin')
        @endif
    </div>
</x-app-layout>