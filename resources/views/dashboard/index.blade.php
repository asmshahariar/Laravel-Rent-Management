<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

        @if(Auth::user()->isTenant())
            @include('dashboard.tenant')
        @elseif(Auth::user()->isOwner())
            @include('dashboard.owner')
        @elseif(Auth::user()->isAdmin())
            @include('dashboard.admin')
        @endif
    </div>
</x-app-layout>