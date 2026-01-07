<?php

namespace App\Livewire\EmailCampaigns;

use App\Models\CampaignSubscriber;
use Livewire\Component;
use Livewire\WithPagination;

class SubscriberList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $newEmail = '';
    public $newName = '';
    public $newTags = '';

    protected function rules()
    {
        return [
            'newEmail' => 'required|email|unique:campaign_subscribers,email',
            'newName' => 'nullable|string|max:255',
            'newTags' => 'nullable|string',
        ];
    }

    public function addSubscriber()
    {
        $this->validate();

        $tags = $this->newTags ? array_map('trim', explode(',', $this->newTags)) : [];

        CampaignSubscriber::create([
            'email' => $this->newEmail,
            'name' => $this->newName,
            'status' => 'active',
            'tags' => $tags,
            'subscribed_at' => now(),
        ]);

        $this->reset(['newEmail', 'newName', 'newTags']);
        session()->flash('success', 'Subscriber added successfully');
    }

    public function unsubscribe($subscriberId)
    {
        $subscriber = CampaignSubscriber::findOrFail($subscriberId);
        $subscriber->unsubscribe();

        session()->flash('success', 'Subscriber unsubscribed');
    }

    public function resubscribe($subscriberId)
    {
        $subscriber = CampaignSubscriber::findOrFail($subscriberId);
        $subscriber->resubscribe();

        session()->flash('success', 'Subscriber reactivated');
    }

    public function deleteSubscriber($subscriberId)
    {
        CampaignSubscriber::findOrFail($subscriberId)->delete();
        session()->flash('success', 'Subscriber deleted');
    }

    public function render()
    {
        $query = CampaignSubscriber::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('email', 'like', "%{$this->search}%")
                  ->orWhere('name', 'like', "%{$this->search}%");
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $subscribers = $query->orderByDesc('created_at')->paginate(20);

        return view('livewire.email-campaigns.subscriber-list', [
            'subscribers' => $subscribers
        ]);
    }
}
