<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Area ini memerlukan konfirmasi password. Masukkan password Anda untuk melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring-teal-500 @error('password') border-red-500 @enderror">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Konfirmasi</button>
        </div>
    </form>
</x-guest-layout>
