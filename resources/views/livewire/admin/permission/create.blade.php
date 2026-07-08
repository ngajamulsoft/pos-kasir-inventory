<div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Permission Input</h5>
                        <form wire.submit.prevent="store" method="POST">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input wire:model="name" id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Enter name" required>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Display Name</label>
                                    <input wire:model="display_name" id="display_name" type="text" class="form-control @error('display_name') is-invalid @enderror" name="display_name" placeholder="Enter display name" required>
                                    @error('display_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <input wire:model="description" id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" placeholder="Enter description" required>
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                            
                            <button type="submit" class="btn btn-primary">Add Permission</button>
                            <button type="button" class="btn btn-secondary" wire:click="$dispatch('formClose')">Close</button>
                        </form>
                    </div>

                </div>
</div>
