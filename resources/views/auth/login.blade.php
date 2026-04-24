<x-guest-layout>
    <div class="min-h-screen bg-[#F1F5F9] flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-5xl rounded-[2.5rem] shadow-2xl flex overflow-hidden border border-white">
            
            <div class="hidden md:flex md:w-5/12 bg-[#1E1B4B] p-12 flex-col justify-between items-center text-center relative">
                <div class="absolute top-8 left-8 opacity-20">
                    <div class="grid grid-cols-4 gap-2">
                        @for ($i = 0; $i < 16; $i++)
                            <div class="w-1 h-1 bg-white rounded-full"></div>
                        @endfor
                    </div>
                </div>
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-login {
        animation: fadeInUp 1s ease-out forwards;
    }
</style>

<div class="relative z-10 mt-10 animate-login">
    <img src="{{ asset('img/PerpusHub (1).png') }}" ...>
</div>
                <div class="relative z-10 mb-10">
                    <h2 class="text-white text-2xl font-black uppercase tracking-tighter italic">PerpusHub</h2>
                    <p class="text-indigo-300 text-xs font-bold mt-2 uppercase tracking-[0.2em]">Sistem Informasi Digital</p>
                </div>
            </div>

            <div class="w-full md:w-7/12 p-10 md:p-16 flex flex-col justify-center bg-white">
                <div class="mb-10 text-center md:text-left">
                    <h1 class="text-3xl font-black text-[#1E1B4B] tracking-tight">EDU-<span class="text-red-500">X</span></h1>
                    <p class="text-indigo-600 font-bold mt-1">Welcome Back !</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div class="group">
                        <label for="email" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Email ID</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="w-full px-5 py-3 bg-slate-50 border-b-2 border-slate-200 focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300 text-sm"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="group">
                        <label for="password" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 ml-1">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full px-5 py-3 bg-slate-50 border-b-2 border-slate-200 focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300 text-sm"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        
                        <div class="flex justify-end mt-2">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-indigo-400 hover:text-indigo-600 uppercase tracking-tighter">Forgot Password ?</a>
                            @endif
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col items-center">
                        <button type="submit" class="w-48 bg-white border border-slate-200 text-[#1E1B4B] py-2.5 rounded-full font-black uppercase tracking-widest text-[11px] shadow-md hover:bg-slate-50 transition-all active:scale-95">
                            Log In
                        </button>
                        
                        <p class="mt-6 text-[10px] font-bold text-slate-400">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 underline">Daftar di sini</a>
                        </p>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>