<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-3">
            <label for="update_password_current_password" class="block text-base font-bold text-gray-800 flex items-center">
                <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-key text-white text-sm"></i>
                </div>
                🔑 Current Password
            </label>
            <input type="password" name="current_password" id="update_password_current_password"
                   class="w-full px-4 py-4 border-2 border-purple-200 rounded-xl focus:ring-4 focus:ring-purple-300 focus:border-purple-500 transition-all duration-300 bg-white hover:bg-purple-50 text-purple-900 font-medium placeholder-purple-400" placeholder="Enter your current password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="space-y-3">
            <label for="update_password_password" class="block text-base font-bold text-gray-800 flex items-center">
                <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-lock text-white text-sm"></i>
                </div>
                🔒 New Password
            </label>
            <input type="password" name="password" id="update_password_password"
                   class="w-full px-4 py-4 border-2 border-purple-200 rounded-xl focus:ring-4 focus:ring-purple-300 focus:border-purple-500 transition-all duration-300 bg-white hover:bg-purple-50 text-purple-900 font-medium placeholder-purple-400" placeholder="Enter your new password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="space-y-3">
            <label for="update_password_password_confirmation" class="block text-base font-bold text-gray-800 flex items-center">
                <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-shield-alt text-white text-sm"></i>
                </div>
                🛡️ Confirm New Password
            </label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation"
                   class="w-full px-4 py-4 border-2 border-purple-200 rounded-xl focus:ring-4 focus:ring-purple-300 focus:border-purple-500 transition-all duration-300 bg-white hover:bg-purple-50 text-purple-900 font-medium placeholder-purple-400" placeholder="Confirm your new password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex justify-center mt-8">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center text-lg">
                <i class="fas fa-save mr-3 text-xl"></i>
                <span>💾 Update Password</span>
            </button>
        </div>

        @if (session('status') === 'password-updated')
            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-xl">
                <p class="text-green-800 font-medium flex items-center">
                    <i class="fas fa-check-circle mr-2 text-green-600"></i>
                    Password updated successfully!
                </p>
            </div>
        @endif
    </form>
</section>
