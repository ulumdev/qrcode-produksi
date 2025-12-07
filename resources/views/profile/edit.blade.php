<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

</x-app-layout>
