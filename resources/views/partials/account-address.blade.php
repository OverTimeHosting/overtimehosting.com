<div id="myAddressModal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="relative w-full max-w-lg p-4">
        <div class="bg-white rounded-lg shadow dark:bg-gray-800">
            <form method="POST" action="{{ route('saveAddress') }}">
                @csrf

                <!-- Hidden Field for Address ID -->
                <input type="hidden" name="id" id="modalAddressId" value="">

                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Address</h3>

                    <div class="grid gap-4">
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-900">Country</label>
                            <input type="text" id="modalCountry" name="country" class="w-full p-2.5 border rounded-lg" required>
                        </div>
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-900">City</label>
                            <input type="text" id="modalCity" name="city" class="w-full p-2.5 border rounded-lg" required>
                        </div>
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-900">Address</label>
                            <textarea id="modalAddress" name="address" rows="3" class="w-full p-2.5 border rounded-lg" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end p-4 border-t">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
