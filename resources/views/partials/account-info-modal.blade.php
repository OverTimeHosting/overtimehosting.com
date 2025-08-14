<div id="accountInformationModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="relative w-full max-w-lg p-4">
        <div class="relative rounded-lg bg-white shadow dark:bg-gray-800">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-700">
                <h3 class="text-lg font-semibold">Edit Address</h3>
                <button type="button" data-modal-toggle="accountInformationModal" class="text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    &times;
                </button>
            </div>
            <form method="POST" action="{{ route('user.address.save') }}" class="p-4">
                @csrf
                <input type="hidden" name="address_index" value="0"> <!-- Dynamically update this -->
                <div class="mb-4">
                    <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="full_name" class="block w-full border-gray-300 rounded">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" class="block w-full border-gray-300 rounded">
                </div>
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                    <textarea name="address" class="block w-full border-gray-300 rounded"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
