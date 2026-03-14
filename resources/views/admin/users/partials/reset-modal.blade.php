<!-- Reset Password Modal -->
<div id="reset-password-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center px-6">
    <div class="absolute inset-0 bg-dpupr-blue-dark/80 backdrop-blur-sm"
        onclick="document.getElementById('reset-password-modal').classList.add('hidden')"></div>
    <div
        class="relative bg-white w-full max-w-md rounded-[40px] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
        <div class="bg-green-50 p-6 border-b-4 border-green-500 flex justify-between items-center">
            <h3 class="text-lg font-black text-green-700 uppercase tracking-tight flex items-center gap-2">
                <i data-lucide="key-round" class="w-5 h-5"></i> Reset Password
            </h3>
            <button type="button" onclick="document.getElementById('reset-password-modal').classList.add('hidden')"
                class="text-gray-400 hover:text-red-500 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="reset-password-form" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="bg-amber-50 p-4 rounded-2xl border-l-4 border-amber-400 mb-4">
                <p class="text-[10px] font-bold text-amber-700 leading-relaxed">
                    Anda akan mereset password untuk user: <span id="reset-target-username" class="font-black uppercase"></span>.
                    Gunakan fitur ini jika user lupa password mereka.
                </p>
            </div>
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest pl-2">Password Baru</label>
                    <div class="relative group" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="password" required
                            class="w-full bg-gray-50 border-2 border-transparent focus:border-green-500 rounded-2xl p-4 pr-12 text-xs font-bold text-dpupr-blue outline-none transition-all"
                            placeholder="Masukkan password baru...">
                        <button type="button" @click="show = !show"
                            class="absolute right-4 inset-y-0 my-auto focus:outline-none">
                            <i x-show="!show" data-lucide="eye" class="w-4 h-4 text-gray-400 hover:text-dpupr-blue"></i>
                            <i x-show="show" data-lucide="eye-off" class="w-4 h-4 text-dpupr-blue"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-black uppercase tracking-widest py-4 rounded-2xl transition-all shadow-lg shadow-green-700/20 flex justify-center items-center gap-2">
                    Reset Password Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
