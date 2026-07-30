<div>
    @if(session('message'))
        <div class="alert alert-{{ session('type') }} alert-dismissible fade show">
            <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span>
            </button>
            {{ session('message') }}
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-responsive-sm">
                <thead>
                <tr>
                    <th>Variant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($variants as $variant)
                <tr>

                    <td>{{ $variant->name }}</td>
                    <td><button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button></td>
                </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-danger">No Data</td>
                    </tr>
                @endforelse
                <tr>
                </tr>
            </tbody>
        </table>
    </div>
</div>


