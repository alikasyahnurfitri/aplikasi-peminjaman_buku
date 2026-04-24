<x-app-layout>
    <div class="min-h-screen bg-[#F8FAFC] flex">
        <aside class="w-72 bg-white border-r border-slate-100 hidden lg:block shadow-sm">
            <div class="p-8">
                <div class="flex items-center space-x-3 text-indigo-600">
                    <div class="p-2 bg-indigo-600 text-white rounded-lg shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-2xl font-black text-slate-800 uppercase">PerpusHub</span>
                </div>
            </div>
            <nav class="px-6 space-y-2 mt-4">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-4 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all font-bold">Dashboard</a>
                <a href="{{ route('admin.buku.index') }}" class="flex items-center space-x-3 p-4 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all font-bold">Kelola Buku</a>
                <a href="{{ route('admin.transaksi.index') }}" class="flex items-center space-x-3 p-4 bg-indigo-50 text-indigo-600 rounded-2xl transition-all font-bold">Peminjaman</a>
            </nav>
        </aside>

        <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
            <div class="mb-10 text-3xl font-black text-slate-800 tracking-tight">Data Peminjaman</div>
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Peminjam</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Buku</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transaksi as $t)
                        <tr>
                            <td class="px-8 py-6 font-black text-slate-800">{{ $t->user->name }}</td>
                            <td class="px-8 py-6 text-indigo-600 font-bold">{{ $t->buku->judul }}</td>
                            <td class="px-8 py-6 text-center">
                                <span class="px-4 py-2 rounded-xl font-black text-[10px] uppercase {{ $t->status == 'dipinjam' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($t->status == 'dipinjam')
                                <form action="{{ route('admin.transaksi.kembali', $t->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold text-xs">Kembalikan</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-8 text-center text-slate-400 italic font-bold">Kosong.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-8">{{ $transaksi->links() }}</div>
        </main>
    </div>
</x-app-layout>