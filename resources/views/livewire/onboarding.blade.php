<div>
    @if ($step == 1)
        <!-- Step 1: Get Started -->
        <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
            <h1 class="text-3xl font-bold mb-4">Welcome to OTH</h1>
            <button wire:click="nextStep" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Get Started
            </button>
        </div>
    @elseif ($step == 2)
        <!-- Step 2: Registration Form -->
        <div class="p-8 bg-white rounded-lg shadow-lg max-w-md mx-auto mt-10">
            <h2 class="text-2xl font-semibold mb-4">Register Your Account</h2>
            <form wire:submit.prevent="register">
                <div class="mb-4">
                    <label class="block text-gray-700">Name</label>
                    <input wire:model="name" type="text" class="w-full p-2 border rounded-lg">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Email</label>
                    <input wire:model="email" type="email" class="w-full p-2 border rounded-lg">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Confirm Email</label>
                    <input wire:model="email_confirmation" type="email" class="w-full p-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Password</label>
                    <input wire:model="password" type="password" class="w-full p-2 border rounded-lg">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Confirm Password</label>
                    <input wire:model="password_confirmation" type="password" class="w-full p-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Phone Number</label>
                    <input wire:model="phone_number" type="text" class="w-full p-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Country</label>
                    <input wire:model="country" type="text" class="w-full p-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">City</label>
                    <input wire:model="city" type="text" class="w-full p-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Address</label>
                    <textarea wire:model="address" class="w-full p-2 border rounded-lg"></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg">
                    Register
                </button>
            </form>
        </div>
    @elseif ($step == 3)
        <!-- Step 3: Email Verification -->
        <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
            <h2 class="text-2xl font-semibold mb-4">Verify Your Email</h2>
            <p class="text-gray-700">A verification link has been sent to your email.</p>
        </div>
    @elseif ($step == 4)
        <!-- Step 4: Thank You -->
        <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
            <h1 class="text-3xl font-bold mb-4">Welcome to OTH!</h1>
            <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Go to Dashboard
            </a>
        </div>
    @endif
</div>
