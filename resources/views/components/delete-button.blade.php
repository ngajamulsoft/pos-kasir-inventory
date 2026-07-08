<div>
    <button
        x-data
        @click="
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.call('{{ $action }}', {{ $id }});
                }
            })
        "
        class="btn btn-danger">
        <i class="fa fa-trash"></i>
    </button>
</div>