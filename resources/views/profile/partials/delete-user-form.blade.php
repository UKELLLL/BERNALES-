<section class="space-y-6">
    <form method="post" action="{{ route('profile.destroy') }}" id="delete-account-form">
        @csrf
        @method('delete')

        <div class="space-y-3">
            <label for="delete_confirmation" class="block text-base font-bold text-red-800 flex items-center">
                <div class="w-8 h-8 bg-red-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                </div>
                ⚠️ Type "DELETE" to confirm
            </label>
            <input type="text" name="delete_confirmation" id="delete_confirmation"
                   class="w-full px-4 py-4 border-2 border-red-200 rounded-xl focus:ring-4 focus:ring-red-300 focus:border-red-500 transition-all duration-300 bg-white hover:bg-red-50 text-red-900 font-medium placeholder-red-400 uppercase"
                   placeholder="Type DELETE here"
                   oninput="checkDeleteConfirmation()">
            <p class="text-sm text-red-600 font-medium">
                This action cannot be undone. All your data will be permanently deleted.
            </p>
        </div>

        <div class="flex justify-center mt-8">
            <button type="submit" id="delete-account-btn"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center text-lg opacity-50 cursor-not-allowed"
                    disabled>
                <i class="fas fa-trash-alt mr-3 text-xl"></i>
                <span>🗑️ Delete My Account</span>
            </button>
        </div>
    </form>

    <script>
        function checkDeleteConfirmation() {
            const input = document.getElementById('delete_confirmation');
            const button = document.getElementById('delete-account-btn');

            if (input.value.toUpperCase() === 'DELETE') {
                button.disabled = false;
                button.classList.remove('opacity-50', 'cursor-not-allowed');
                button.classList.add('opacity-100', 'cursor-pointer');
            } else {
                button.disabled = true;
                button.classList.add('opacity-50', 'cursor-not-allowed');
                button.classList.remove('opacity-100', 'cursor-pointer');
            }
        }
    </script>
</section>
