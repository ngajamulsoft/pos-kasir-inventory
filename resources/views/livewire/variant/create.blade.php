<div>
    <form wire:submit.prevent="store" method="POST">
    <div class="input-group mb-3">

        <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Variant" >
        <div class="input-group-append">
            
        <button type="submit" class="btn btn-primary" >Add</button>
    </div>
</form>
</div>
