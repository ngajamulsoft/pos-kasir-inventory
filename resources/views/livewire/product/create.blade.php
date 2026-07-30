<div>
    <div class="row">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Input Product</h5>
                <form wire:submit.prevent="store" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="image">Image Upload</label>
                            <input type="file" 
                            wire:model="image" name="image"
                            id="image"
                            accept="image/*"
                            class="form-control mb-3">
                            @error('image')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                            <img    
                            src="{{ $image
                                ? $image->temporaryUrl()
                                : 'https://placehold.co/200x200' }}"
                            class="img-thumbnail rounded"
                            width="200">
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Produk :</label>
                                <input wire:model="name" type="text" class="form-control mb-3  @error('name') is-invalid @enderror"  
                                wire:model="name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Kategori :</label>
                                <select wire:model="category" class="form-control mb-3 @error('category') is-invalid @enderror">
                                    <option value="">Select Category</option>
                                    @foreach ( $categories as $category )
                                        <option value = "{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>

                                @error('category')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Deskripsi :</label>
                                <input wire:model="description" type="text" class="form-control mb-3 @error('description') is-invalid @enderror" placeholder="Description" wire:model="description">
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-responsive-sm">
                                <thead>
                                    <tr>
                                        <th>Variant</th>
                                        <th>Harga Modal</th>
                                        <th>Harga Jual</th>
                                        <th>
                                            <button
                                                type="button"
                                                class="btn btn-success d-flex align-items-center"
                                                wire:click="addDetail"      
                                            >
                                                <i class="fa fa-plus"> </i> &nbsp; Variant
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($details as $index => $detail)
                                <tr>
                                    <td wire:key="detail-{{ $index }}">
                                        <select class="form-control @error('details.'.$index.'.variant_id') is-invalid @enderror" wire:model="details.{{ $index }}.variant_id">
                                            <option value="">Select Variant</option>
                                            @foreach($variants as $variant)
                                                <option value="{{ $variant->id }}">{{ $variant->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('details.'.$index.'.variant_id')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </td>
                                    <td>
                                        
                                        <input type="number" wire:model="details.{{ $index }}.harga_modal" class="form-control @error('details.'.$index.'.harga_modal') is-invalid @enderror">
                                        @error('details.'.$index.'.harga_modal')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                    <td>
                                        <input type="number" wire:model="details.{{ $index }}.harga_jual" class="form-control @error('details.'.$index.'.harga_jual') is-invalid @enderror">
                                        @error('details.'.$index.'.harga_jual')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                    <td>
                                            @if(count($details) > 1)
                                                <button wire:click="removeDetail({{ $index }})" type="button" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                            @else
                                                <button wire:click="removeDetail({{ $index }})" type="button" class="btn btn-danger" disabled><i class="fa fa-trash" ></i></button>
                                        @endif
                                    </td>
                                    
                                    
                                </tr>
                                @endforeach

                                
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <button type="button" class="btn btn-secondary" wire:click="$dispatch('formClose')">Close</button>
                </form>
        </div>
    </div>
</div>
