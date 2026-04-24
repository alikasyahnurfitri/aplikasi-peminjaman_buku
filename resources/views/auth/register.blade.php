<x-guest-layout>
    <div class="min-h-screen bg-[#FDF2F8] flex items-center justify-center p-4 md:p-10">
        <div class="bg-white w-full max-w-5xl rounded-[3rem] shadow-2xl shadow-pink-200/50 flex overflow-hidden border border-white">
            
            <div class="w-full md:w-1/2 p-10 md:p-16 flex flex-col justify-center">
                <div class="mb-8">
                    <div class="flex items-center space-x-2 text-indigo-600 mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <span class="font-black uppercase tracking-tighter">PerpusHub</span>
                    </div>
                    <h2 class="text-4xl font-black text-slate-800 tracking-tight">Sign up</h2>
                    <p class="text-slate-400 font-bold mt-2 text-sm">Buat akun untuk mulai meminjam buku.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Full Name</label>
                        <input type="text" name="name" :value="old('name')" required autofocus
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300"
                            placeholder="Nama Lengkap">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <input type="email" name="email" :value="old('email')" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300"
                            placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300"
                            placeholder="Minimal 8 karakter">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 transition-all placeholder:text-slate-300"
                            placeholder="Ulangi password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-[2rem] font-black uppercase tracking-[0.2em] text-sm hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-200 transition-all active:scale-[0.98]">
                            Create an account
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-slate-500 text-sm font-bold">Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Sign In</a>
                    </p>
                </div>
            </div>

            <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-indigo-50 via-pink-50 to-white p-12 flex-col justify-center items-center relative">
                <div class="absolute top-20 right-20 w-16 h-16 bg-white rounded-2xl shadow-xl shadow-indigo-100 flex items-center justify-center animate-bounce">
                    <svg class="w-8 h-8 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2H7a1 1 0 100-2h.01zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                </div>
                
                <div class="absolute bottom-20 left-20 w-24 h-24 bg-white rounded-3xl shadow-xl shadow-pink-100 flex items-center justify-center animate-pulse">
                    <svg class="w-12 h-12 text-pink-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path></svg>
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
                       <p class="text-indigo-900 font-black text-xl italic uppercase tracking-tighter">PerpusHub</p>
                       <p class="text-slate-400 font-bold text-sm">Make the most out of it.</p>
                   </div>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>