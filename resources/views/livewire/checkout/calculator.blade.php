<div class="card mt-3">
   <div class="card-body ">
      <h5 class="card-title">Payment Calculator</h5>
      <input class="form-control border-danger fw-bold" type="text" placeholder="Enter payment amount" value="{{  $this->formattedDisplay }}" readonly>
      <div class="d-flex gap-2 mt-2">
         <button wire:click="clear" class="btn btn-danger flex-fill">
            Clear
         </button>

      </div>
      <div class="d-flex gap-2 mt-2">
         <button wire:click="pressNumber(7)" class="btn btn-secondary flex-fill">
            7
         </button>

         <button wire:click="pressNumber(8)" class="btn btn-secondary flex-fill">
            8
         </button>

         <button wire:click="pressNumber(9)" class="btn btn-secondary flex-fill">
            9
         </button>

      </div>
      <div class="d-flex gap-2 mt-2">
         <button wire:click="pressNumber(4)" class="btn btn-secondary flex-fill">
            4
         </button>

         <button wire:click="pressNumber(5)" class="btn btn-secondary flex-fill">
            5
         </button>

         <button wire:click="pressNumber(6)" class="btn btn-secondary flex-fill">
            6
         </button>

      </div>
      <div class="d-flex gap-2 mt-2">
         <button wire:click="pressNumber(1)" class="btn btn-secondary flex-fill">
            1
         </button>

         <button wire:click="pressNumber(2)" class="btn btn-secondary flex-fill">
            2
         </button>

         <button wire:click="pressNumber(3)" class="btn btn-secondary flex-fill">
            3
         </button>

      </div>
      <div class="d-flex gap-2 mt-2">
         <button wire:click="pressNumber('0')" class="btn btn-secondary fw-bold flex-fill">
            0
         </button>

         <button wire:click="pressNumber('000')" class="btn btn-primary fw-bold flex-fill">
            000
         </button>

         <button wire:click="calculate" class="btn btn-danger flex-fill fw-bold fs-4">
            BAYAR
         </button>
         
      </div>
   </div>
</div>
