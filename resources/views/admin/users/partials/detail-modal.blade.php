<!-- Detail User Modal -->
<div id="detail-user-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center px-6">
    <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-sm"
        onclick="document.getElementById('detail-user-modal').classList.add('hidden')"></div>
    <div
        class="relative bg-white w-full max-w-md rounded-[40px] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div class="bg-amber-50 p-6 border-b-4 border-dpupr-yellow flex justify-between items-center">
            <h3 class="text-lg font-black text-dpupr-blue uppercase tracking-tight flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5"></i> Detail User
            </h3>
            <button type="button" onclick="document.getElementById('detail-user-modal').classList.add('hidden')"
                class="text-gray-400 hover:text-red-500 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Username</span>
                    <span id="detail-username" class="text-xs font-black text-dpupr-blue uppercase"></span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Role</span>
                    <span id="detail-role" class="text-[9px] font-black text-white px-3 py-1 rounded-full uppercase tracking-wider shadow-sm"></span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Password</span>
                    <span class="text-xs font-bold text-gray-400 italic">•••••••• (Terenkripsi)</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Terdaftar</span>
                    <span id="detail-created" class="text-xs font-bold text-gray-600"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Update Terakhir</span>
                    <span id="detail-updated" class="text-xs font-bold text-gray-600"></span>
                </div>
            </div>
            <div class="pt-4">
                <button type="button" onclick="document.getElementById('detail-user-modal').classList.add('hidden')"
                    class="w-full bg-dpupr-blue hover:bg-blue-900 text-white font-black uppercase tracking-widest py-4 rounded-2xl transition-all shadow-lg shadow-blue-900/20">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>
</div>
