<x-app-layout>
    <div class="min-h-screen bg-[#F8FAFC] py-12 px-4">
        <div class="max-w-3xl mx-auto">
            
            <div class="mb-8">
                <a href="{{ route('admin.buku.index') }}" class="inline-flex items-center space-x-2 text-indigo-600 font-black text-sm uppercase tracking-wider hover:text-indigo-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>

            <div class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight mb-2">Edit Data Buku</h1>
                <p class="text-slate-500 font-medium italic">Perbarui informasi koleksi buku: <span class="text-indigo-600">"{{ $buku->judul }}"</span></p>
            </div>

            <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-10 md:p-16">
                    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-8">
                            <div class="group">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-indigo-600 transition-colors">Judul Buku</label>
                                <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" 
                                    class="w-full px-8 py-5 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 text-lg transition-all"
                                    placeholder="Masukkan judul buku..." required>
                            </div>

                            <div class="group">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-indigo-600 transition-colors">Penulis</label>
                                <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" 
                                    class="w-full px-8 py-5 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 text-lg transition-all"
                                    placeholder="Nama penulis..." required>
                            </div>

                            <div class="group">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 group-focus-within:text-indigo-600 transition-colors">Jumlah Stok</label>
                                <div class="relative">
                                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" 
                                        class="w-full px-8 py-5 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-0 font-bold text-slate-700 text-lg transition-all"
                                        placeholder="0" required>
                                    <span class="absolute right-8 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase tracking-widest">Unit</span>
                                </div>
                            </div>

                            <div class="pt-6">
                                <button type="submit" class="w-full bg-indigo-600 text-white py-6 rounded-[2rem] font-black uppercase tracking-[0.2em] text-sm hover:bg-indigo-700 hover:shadow-2xl hover:shadow-indigo-200 transition-all active:scale-[0.98]">
                                    Simpan Perubahan
                                </button>
                                <p class="text-center text-slate-400 text-[10px] font-bold mt-6 uppercase tracking-tighter italic">Pastikan data yang anda masukkan sudah benar</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>