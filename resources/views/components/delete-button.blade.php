<div x-data>
    <button
        type="button"
        class="btn btn-danger"
        @click="
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.call(@js($action), @js($id));
                }
            })
        "
    >
        <i class="fa fa-trash fa-fw"></i>
    </button>
</div>