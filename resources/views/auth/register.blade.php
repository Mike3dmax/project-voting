<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create Account</h1>
        <p class="text-sm text-gray-500 mt-1">Choose your account type</p>
    </div>

    <div class="flex flex-col space-y-4">
        <a href="{{ route('register.student') }}" class="w-full py-4 px-6 text-center text-base font-semibold text-gray-900 bg-white border-2 border-gray-200 rounded-xl hover:border-brand-600 hover:text-brand-600 transition-all">
            Student Voter
        </a>
        <a href="{{ route('register.admin') }}" class="w-full py-4 px-6 text-center text-base font-semibold text-gray-900 bg-white border-2 border-gray-200 rounded-xl hover:border-brand-600 hover:text-brand-600 transition-all">
            Admin
        </a>
    </div>

    <p class="text-center text-sm text-gray-500 mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">Sign in</a>
    </p>
</x-guest-layout>
