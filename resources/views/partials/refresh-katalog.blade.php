<script>
    // Segarkan daftar stok tiap 30 detik, kecuali pengguna sedang mengisi formulir.
    setInterval(() => {
        if (document.hidden || document.activeElement?.matches('input, select, textarea')) return;
        window.location.reload();
    }, 30000);
</script>
