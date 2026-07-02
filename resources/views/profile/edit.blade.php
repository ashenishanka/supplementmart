<x-layouts.storefront title="Account Settings">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Account Settings</h1>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">&larr; My Orders</a>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-layouts.storefront>
