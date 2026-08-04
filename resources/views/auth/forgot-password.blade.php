<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Lupa password? Masukkan email Anda dan kami akan mengirimkan link untuk mengatur ulang password.
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring-teal-500 @error('email') border-red-500 @enderror">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="btn-primary">Kirim Link Reset</button>
        </div>
    </form>
</x-guest-layout>
