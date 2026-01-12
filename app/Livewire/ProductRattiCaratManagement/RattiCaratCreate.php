<?php

namespace App\Livewire\ProductRattiCaratManagement;

use Livewire\Component;
use App\Models\RattiCarat;
use App\Models\Category;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class RattiCaratCreate extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;


    /** Profile */
    public $ratti;
    public $carat;
    public $category_id;
    public $amount;
    public $created_by;
    public $updated_by;
    public $categories = [];

     public function mount()
    {
        $this->categories = Category::all();
    }

    /** Step Validation */
    protected function Rules()
    {
        return [
            'ratti' => 'required|max:255',
            'carat' => 'required',
            'category_id' => 'required|unique:ratti_carats,category_id',
            'amount' => 'required'
        ];
    }

    public function save()
    {
        $this->validate($this->Rules());

        $rattiCarat = new RattiCarat();
        $rattiCarat->ratti = $this->ratti;
        $rattiCarat->carat = $this->carat;
        $rattiCarat->category_id = $this->category_id;
        $rattiCarat->amount = $this->amount;
        $rattiCarat->created_by = Auth::user()->id;
        $rattiCarat->updated_by = null;
        $rattiCarat->save();
        
        $this->toast('Success', 'Ratti Carat created successfully!', 'success');
        $this->reset();
    }

    public function render()
    {
       
        return view('livewire.product-ratti-carat.create');
    }
}
