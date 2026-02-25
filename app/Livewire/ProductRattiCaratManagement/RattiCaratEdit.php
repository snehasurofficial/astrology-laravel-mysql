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
use Illuminate\Validation\Rule;

class RattiCaratEdit extends Component

{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;


    /** Profile */
    public $ratti = 1;
    public $carat;
    public $category_id;
    public $amount;
    public $created_by;
    public $updated_by;
    public $categories = [];
    public $rattiCarat;
    public $rattiCaratId;
    public $caratFromRatti;
    public $rattiFromCarat;
    public function mount($id)
    {
        $this->categories = Category::all();

        $this->rattiCaratId = $id;
        $this->rattiCarat = RattiCarat::findOrFail($id);

        $this->fill([
            'ratti' => $this->rattiCarat->ratti,
            'carat' => $this->rattiCarat->carat,
            'category_id' => $this->rattiCarat->category_id,
            'amount' => $this->rattiCarat->amount
        ]);

        $this->updateConversions();
    }

    /** Step Validation */
    protected function Rules()
    {
        return [
            'ratti' => 'required|max:255',
            'carat' => 'required',
            // 'category_id' => 'required|unique:ratti_carats,category_id,' . $this->rattiCaratId,
            'amount' => 'required'
        ];
    }

    public function save()
    {
        $this->validate($this->Rules());

        $this->rattiCarat->ratti = $this->ratti;
        $this->rattiCarat->carat = $this->carat;
        // $this->rattiCarat->category_id = $this->category_id;
        // $this->rattiCarat->amount = $this->amount;
        $this->rattiCarat->updated_by = Auth::user()->id;
        $this->rattiCarat->update();

        $this->toast('Success', 'Ratti Carat Updated successfully!', 'success');
        $this->updateConversions();
    }

    public function updatedRatti($value)
    {
        $this->updateConversions();
    }

    public function updatedCarat($value)
    {
        $this->updateConversions();
    }

    private function updateConversions()
    {
        // Ratti to Carat: carat = ratti * (carat/ratti_base)
        $ratti = floatval($this->ratti);
        $carat = floatval($this->carat);
        $this->caratFromRatti = ($ratti > 0 && $carat > 0) ? round($ratti * ($carat / $ratti), 3) : null;
        // Carat to Ratti: ratti = carat * (ratti/ratti_base)
        $this->rattiFromCarat = ($carat > 0 && $ratti > 0) ? round($carat * ($ratti / $carat), 3) : null;
    }

    public function render()
    {

        return view('livewire.product-ratti-carat.edit');
    }
}
