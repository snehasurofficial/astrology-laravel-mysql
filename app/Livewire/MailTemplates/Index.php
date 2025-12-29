<?php

namespace App\Livewire\MailTemplates;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MailTemplate;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $perPage = 15;

    protected $listeners = ['templateSaved' => '$refresh', 'delete' => 'delete'];
    protected $queryString = ['search'];

    public function updatingSearch() { $this->resetPage(); }

    public function delete($id)
    {
        MailTemplate::findOrFail($id)->delete();
         $this->toast('Deleted!', 'Template deleted successfully.', 'success');

    }

    public function render()
    {
        $query = MailTemplate::query();

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('subject', 'like', '%'.$this->search.'%');
        }

        $templates = $query->orderBy('updated_at','desc')->paginate($this->perPage);

        return view('livewire.mail-templates.index', compact('templates'));
    }


}
