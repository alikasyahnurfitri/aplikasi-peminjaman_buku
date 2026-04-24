<header class="bg-white/90 backdrop-blur-sm border-b border-slate-100 flex items-center justify-between p-6 shadow-sm shadow-slate-50 relative z-20">
    <div>
        <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">PerpusHub Dashboard</h2>
    </div>

    <div class="flex items-center space-x-6">
        <div class="inline-flex items-center px-4 py-2 bg-emerald-50 text-emerald-600 rounded-full border border-emerald-100 text-xs font-bold space-x-2 shadow-inner">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span>STATUS: ONLINE</span>
        </div>

        <div class="flex items-center space-x-3">
            <div class="font-bold text-slate-700 text-sm">
                {{ Auth::user()->name }} <span class="text-slate-400 font-medium">(Admin)</span>
            </div>
            <div class="p-3 bg-slate-100 rounded-2xl shadow-inner">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-rose-500 font-bold hover:underline">Keluar</button>
            </form>
        </div>
    </div>
</header>