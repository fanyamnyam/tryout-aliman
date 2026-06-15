{{-- MODAL DELETE --}}
<div id="deleteModal" class="fixed inset-0 z-[150] hidden">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
    
    {{-- Modal Content --}}
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="relative bg-white rounded-[40px] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-md w-full p-10 border border-slate-100">
            
            {{-- Warning Icon --}}
            <div class="flex items-center justify-center w-20 h-20 mx-auto bg-red-50 rounded-3xl mb-6 border border-red-100">
                <i class="ph-bold ph-warning-octagon text-red-500 text-4xl"></i>
            </div>

            <h3 class="text-2xl font-black text-slate-900 text-center mb-2">Hapus Tryout?</h3>
            <p class="text-sm text-slate-500 text-center mb-10 leading-relaxed">
                Apakah Anda yakin ingin menghapus <strong id="delete-item-title" class="text-slate-800 italic">Tryout ini</strong> secara permanen? Data yang sudah dihapus tidak bisa dikembalikan.
            </p>

            {{-- Form Aksi --}}
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" onclick="closeDeleteModal()" 
                            class="flex-1 py-4 bg-slate-100 text-slate-700 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all active:scale-95">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 py-4 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition-all shadow-lg shadow-red-200 active:scale-95">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 🔥 JAVASCRIPT LOGIC UNTUK MODAL --}}
<script>
    function openDeleteModal(event, id, title) {
        // Mencegah bubbling agar tidak trigger onclick dari card/parent
        if(event) event.stopPropagation();

        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const label = document.getElementById('delete-item-title');

        // Pasang URL hapus secara dinamis sesuai ID tryout
        form.action = `/guru/tryout/${id}`;
        
        // Tampilkan judul tryout di teks konfirmasi
        label.innerText = title;

        // Munculkan modal
        modal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
    }
</script>