<!-- Edit User Modal -->
<div id="edit-user-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center px-6">
    <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-sm"
        onclick="document.getElementById('edit-user-modal').classList.add('hidden')"></div>
    <div
        class="relative bg-white w-full max-w-md rounded-[40px] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div class="bg-blue-50 p-6 border-b-4 border-dpupr-blue flex justify-between items-center">
            <h3 class="text-lg font-black text-dpupr-blue uppercase tracking-tight flex items-center gap-2">
                <i data-lucide="user-cog" class="w-5 h-5"></i> Edit User
            </h3>
            <button type="button" onclick="document.getElementById('edit-user-modal').classList.add('hidden')"
                class="text-gray-400 hover:text-red-500 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="edit-user-form" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Username</label>
                    <input type="text" name="username" id="edit-username" required
                        class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all"
                        placeholder="Edit username...">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Password Lama
                        <span class="normal-case text-[8px] font-bold opacity-50">(Kosongkan jika hanya edit username)</span></label>
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="current_password"
                            class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 pr-12 text-xs font-bold text-dpupr-blue outline-none transition-all"
                            placeholder="Masukkan password lama user...">
                        <button type="button" @click="show = !show"
                            class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                            <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                            <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                        </button>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Password Baru
                        <span class="normal-case text-[8px] font-bold opacity-50">(Kosongkan jika tidak ganti)</span></label>
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="password"
                            class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 pr-12 text-xs font-bold text-dpupr-blue outline-none transition-all"
                            placeholder="Minimal 8 karakter...">
                        <button type="button" @click="show = !show"
                            class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                            <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                            <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                        </button>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Role / Hak Akses</label>
                    <select name="role" id="edit-role" required
                        class="w-full bg-gray-50 border-2 border-transparent focus:border-dpupr-yellow rounded-2xl p-4 text-xs font-bold text-dpupr-blue outline-none transition-all appearance-none cursor-pointer">
                        <option value="admin">ADMIN</option>
                        <option value="super_admin">SUPER ADMIN</option>
                    </select>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-dpupr-blue hover:bg-blue-900 text-white font-black uppercase tracking-widest py-4 rounded-2xl transition-all shadow-lg shadow-blue-900/20 flex justify-center items-center gap-2">
                    Update Data User
                </button>
            </div>
        </form>
    </div>
</div>
