<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use App\Models\Astrologer;
use App\Traits\WithSweetAlert;

class EditAstrologer extends Component
{
    use WithSweetAlert;

    public $astrologerId;
    public $astrologer;
    public $kyc_status;
    public $online_status;
    public $rate;
    public $experience;
    public $languages;

    public function mount($id)
    {
        $this->astrologerId = $id;
        $this->astrologer = Astrologer::findOrFail($id);
        $this->kyc_status = $this->astrologer->kyc_status;
        $this->online_status = $this->astrologer->online_status;
        $this->rate = $this->astrologer->rate;
        $this->experience = $this->astrologer->experience;
        $this->languages = $this->astrologer->languages;
    }

    public function save()
    {
        $this->astrologer->kyc_status = $this->kyc_status;
        $this->astrologer->online_status = $this->online_status;
        $this->astrologer->rate = $this->rate;
        $this->astrologer->experience = $this->experience;
        $this->astrologer->languages = $this->languages;
        $this->astrologer->save();
        $this->js("Swal.fire('Saved!', 'Astrologer updated successfully', 'success')");
    }

    public function render()
    {
        return view('livewire.astrologer-management.edit-astrologer');
    }
}
