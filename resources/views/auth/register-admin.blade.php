<x-guest-layout>
 <div class="text-center mb-6">
 <h1 class="text-2xl font-bold text-gray-900">Admin Registration</h1>
 <p class="text-sm text-gray-500 mt-1">Create an admin account</p>
 </div>

 <form method="POST" action="{{ route('register.admin') }}" data-ajax="true" class="space-y-5">
 @csrf

 <div>
 <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
 <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="admin@example.com">
 <x-input-error :messages="$errors->get('email')" class="mt-2" />
 </div>

 <div>
 <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
 <input id="password" type="password" name="password" required autocomplete="new-password"
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;">
 <x-input-error :messages="$errors->get('password')" class="mt-2" />
 </div>

 <div>
 <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
 <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;">
 <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
 </div>

 <button type="submit" class="w-full py-3 px-4 text-sm font-semibold text-white bg-brand-600 rounded-xl hover:bg-brand-700 transition-all shadow-lg shadow-brand-200 hover:shadow-xl hover:shadow-brand-300">
 Create Admin Account
 </button>

 <p class="text-center text-sm text-gray-500">
 Already have an account?
 <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">Sign in</a>
 </p>
 </form>
</x-guest-layout>