<?php

namespace App\Livewire\SkillManagement;

use Livewire\Component;
use App\Models\Skill;
use Illuminate\Support\Str;

class SkillForm extends Component
{
    public $skillId;
    public $name;
    public $slug;
    public $status = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:skills,slug',
        'status' => 'boolean',
    ];

    protected $listeners = ['open-skill-form' => 'openSkillForm'];

    public function mount($skillId = null)
    {
        if ($skillId) {
            $this->openSkillForm(['id' => $skillId]);
        }
    }

    public function openSkillForm($payload)
    {
        if (isset($payload['id']) && $payload['id']) {
            $skill = Skill::findOrFail($payload['id']);
            $this->skillId = $skill->id;
            $this->name = $skill->name;
            $this->slug = $skill->slug;
            $this->status = $skill->status;
            $this->rules['slug'] .= ",{$skill->id}";
        } else {
            $this->skillId = null;
            $this->name = '';
            $this->slug = '';
            $this->status = true;
        }
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $this->validate();
        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'status' => $this->status,
        ];
        if ($this->skillId) {
            Skill::findOrFail($this->skillId)->update($data);
            session()->flash('success', 'Skill updated successfully.');
        } else {
            Skill::create($data);
            session()->flash('success', 'Skill created successfully.');
        }
        $this->dispatch('skillUpdated');
    }

    public function render()
    {
        return view('livewire.skill-management.skill-form');
    }
}
