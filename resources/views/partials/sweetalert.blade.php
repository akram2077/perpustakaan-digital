<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Penampung Pesan dari Laravel Blade -->
<div id="swal-data"
     data-success="{{ session('success') }}"
     data-error="{{ session('error') }}"
     data-warning="{{ session('warning') }}"
     data-info="{{ session('info') }}"
     data-errors="{{ $errors->any() ? implode('<br>', $errors->all()) : '' }}"
     hidden>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swalEl = document.getElementById('swal-data');
        const successMsg = swalEl.dataset.success;
        const errorMsg   = swalEl.dataset.error;
        const warningMsg = swalEl.dataset.warning;
        const infoMsg    = swalEl.dataset.info;
        const valErrors  = swalEl.dataset.errors;

        // Konfigurasi Toast standar
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        // 1. Notifikasi Sukses
        if (successMsg) {
            Toast.fire({
                icon: 'success',
                title: successMsg
            });
        }

        // 2. Notifikasi Error / Gagal
        if (errorMsg) {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: errorMsg,
                confirmButtonColor: '#161619',
                confirmButtonText: 'Tutup'
            });
        }

        // 3. Notifikasi Peringatan (Warning)
        if (warningMsg) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: warningMsg,
                confirmButtonColor: '#161619',
                confirmButtonText: 'Mengerti'
            });
        }

        // 4. Notifikasi Informasi
        if (infoMsg) {
            Toast.fire({
                icon: 'info',
                title: infoMsg
            });
        }

        // 5. Error Validasi Form ($errors)
        if (valErrors) {
            Swal.fire({
                icon: 'error',
                title: 'Periksa Kembali Input Anda',
                html: valErrors,
                confirmButtonColor: '#161619',
                confirmButtonText: 'Perbaiki'
            });
        }

        // 6. Konfirmasi Hapus Otomatis (untuk form dengan class="form-delete")
        document.querySelectorAll('.form-delete').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const rawPesan = this.getAttribute('data-confirm') || 'Data yang dihapus tidak dapat dikembalikan!';
                const pesan = rawPesan.replace(/['"]?\);?\s*$/, '');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: pesan,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>