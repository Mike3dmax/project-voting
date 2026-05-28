<x-guest-layout>
 <div class="text-center mb-6">
 <h1 class="text-2xl font-bold text-gray-900">Student Registration</h1>
 <p class="text-sm text-gray-500 mt-1">Register to start voting</p>
 </div>

 <form method="POST" action="{{ route('register.student') }}" data-ajax="true" class="space-y-5">
 @csrf

 <div class="grid grid-cols-2 gap-4">
 <div>
 <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">First Name</label>
 <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="John">
 <x-input-error :messages="$errors->get('name')" class="mt-2" />
 </div>
 <div>
 <label for="lastname" class="block text-sm font-medium text-gray-700 mb-1.5">Last Name</label>
 <input id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" required
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="Doe">
 <x-input-error :messages="$errors->get('lastname')" class="mt-2" />
 </div>
 </div>

 <div>
 <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
 <input id="email" type="email" name="email" value="{{ old('email') }}" required
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="you@example.com">
 <x-input-error :messages="$errors->get('email')" class="mt-2" />
 </div>

 <div>
 <label for="course" class="block text-sm font-medium text-gray-700 mb-1.5">Course</label>
 <input id="course" type="text" name="course" value="{{ old('course') }}"
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors"
 placeholder="e.g. BSIT, BSCS, BSCrim">
 <x-input-error :messages="$errors->get('course')" class="mt-2" />
 </div>

 <div>
 <label for="year" class="block text-sm font-medium text-gray-700 mb-1.5">Year</label>
 <select id="year" name="year"
 class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-brand-500 focus:bg-white transition-colors">
 <option value="">Select Year</option>
 <option value="1st Year" {{ old('year') == '1st Year' ? 'selected' : '' }}>1st Year</option>
 <option value="2nd Year" {{ old('year') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
 <option value="3rd Year" {{ old('year') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
 <option value="4th Year" {{ old('year') == '4th Year' ? 'selected' : '' }}>4th Year</option>
 </select>
 <x-input-error :messages="$errors->get('year')" class="mt-2" />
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
 Create Account
 </button>

 <p class="text-center text-sm text-gray-500">
 Already have an account?
 <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">Sign in</a>
 </p>
 </form>
</x-guest-layout>