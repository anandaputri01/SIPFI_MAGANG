<script>
    function showDetail(username, role, created, updated) {
        const modal = document.getElementById('detail-user-modal');
        const usernameEl = document.getElementById('detail-username');
        const roleEl = document.getElementById('detail-role');
        const createdEl = document.getElementById('detail-created');
        const updatedEl = document.getElementById('detail-updated');

        usernameEl.innerText = username;
        roleEl.innerText = role === 'super_admin' ? 'SUPER ADMIN' : 'ADMIN';
        roleEl.className = 'text-[9px] font-black text-white px-3 py-1 rounded-full uppercase tracking-wider shadow-sm ' + 
                          (role === 'super_admin' ? 'bg-dpupr-blue' : 'bg-gray-400');
        createdEl.innerText = created;
        updatedEl.innerText = updated;

        modal.classList.remove('hidden');
    }

    function resetUserPassword(id, username) {
        const modal = document.getElementById('reset-password-modal');
        const form = document.getElementById('reset-password-form');
        const usernameEl = document.getElementById('reset-target-username');

        form.action = `/admin/users/${id}/reset-password`;
        usernameEl.innerText = username;

        modal.classList.remove('hidden');
    }

    function editUser(id, username, role) {
        const modal = document.getElementById('edit-user-modal');
        const form = document.getElementById('edit-user-form');
        const usernameInput = document.getElementById('edit-username');
        const roleSelect = document.getElementById('edit-role');

        form.action = `/admin/users/${id}`;
        usernameInput.value = username;
        roleSelect.value = role;

        modal.classList.remove('hidden');
    }
</script>
