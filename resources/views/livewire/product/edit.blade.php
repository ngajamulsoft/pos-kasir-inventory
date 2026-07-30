<div>
    <div class="row">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Edit Product</h5>
                <form wire:submit.prevent="update" >
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="image">Image</label>
                            <input type="file" 
                            wire:model="image" name="image"
                            id="image"
                            accept="image/*"
                            class="form-control mb-3">
                            @error('image')
                                <span class="text-danger">{{$message}}</span>
                            @enderror

                            @if($image)
                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    class="img-thumbnail rounded"
                                    width="200">

                            @elseif($oldImage)
                                <img
                                    src="{{ asset($oldImage) }}"
                                    class="img-thumbnail rounded"
                                    width="200">

                            @else
                                <img
                                    src="https://placehold.co/200x200"
                                    class="img-thumbnail rounded"
                                    width="200">
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Produk :</label>
                                <input wire:model="name" type="text" class="form-control mb-3  @error('name') is-invalid @enderror" placeholder="Product Name" wire:model="name">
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

                    @if(session('message'))
                        <div class="alert alert-{{ session('type') }} alert-dismissible fade show">
                            <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span class="mdi mdi-close"></span>
                            </button>
                            {{ session('message') }}
                        </div>
                    @endif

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
                                    @foreach ($details as $index => $detail )
                                   <tr wire:key="detail-{{ $detail['id']??'new-'.$index }}">
                                       <td>
                                           <select class="form-control @error('details.'.$index.'.variant_id') is-invalid @enderror" wire:model.live="details.{{ $index }}.variant_id">
                                            <option value="">-- Pilih Variant --</option>
                                              @foreach ($variants as $item )
                                                  <option value="{{ $item->id }}">
                                                    {{ $item->name }}
                                                  </option>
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
                                                <span class="invalid-feedback">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                       </td>
                                       <td>
                                           <input type="number" wire:model="details.{{ $index }}.harga_jual" class="form-control @error('details.'.$index.'.harga_jual') is-invalid @enderror">
                                           @error('details.'.$index.'.harga_jual')
                                                <span class="invalid-feedback">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                       </td>
                                       <td>
                                            @if(count($details) > 1)
                                                <button wire:click="removeDetail({{ $index }})" type="button" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                            @else
                                                <button wire:click="removeDetail({{ $index }})" type="button" class="btn btn-danger" disabled><i class="fa fa-trash"></i></button>
                                           @endif
                                       </td>
                                       
                                      
                                       
                                   </tr>
                                   @endforeach
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <button type="button" wire:click="update" class="btn btn-primary">Update Product</button>
                    <button type="button" class="btn btn-secondary" wire:click="$dispatch('formClose')">Close</button>
                </form>
            </div>
        </div>
    </div>
</div>
