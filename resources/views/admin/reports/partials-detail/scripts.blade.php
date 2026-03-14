<script>
    function toggleKeteranganField() {
        const statusSelect = document.getElementById('status-select');
        const keteranganContainer = document.getElementById('keterangan-status-container');
        
        if (statusSelect.value === 'Selesai-Belum Terealisasi') {
            keteranganContainer.classList.remove('hidden');
        } else {
            keteranganContainer.classList.add('hidden');
        }
    }
</script>
