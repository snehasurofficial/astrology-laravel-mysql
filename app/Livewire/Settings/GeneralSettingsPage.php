<?php

namespace App\Livewire\Settings;


use Livewire\Component;
use App\Models\GeneralSettings as GeneralSettingsModel;
use App\Traits\WithSweetAlert;

use Livewire\WithFileUploads;

class GeneralSettingsPage extends Component
{
    use WithSweetAlert, WithFileUploads;

    public $email;
    public $phone;
    public $address;
    public $website_url;
    public $support_email;
    public $support_phone;
    public $company_name;
    public $company_logo; // Will be an UploadedFile instance
    public $footer_text;
    public $meta_title;
    public $meta_description;
    public $meta_keywords;
    public $whatsapp;
    public $telegram;
    public $youtube;
    public $tiktok;
    public $snapchat;
    public $pinterest;
    public $skype;
    public $fax;
    public $map_embed_url;
    public $social_links = [];
    public $other = [];
    public $activeTab = 'contact';

    public function mount()
    {
        $settings = GeneralSettingsModel::first();
        if ($settings) {
            $this->email = $settings->email;
            $this->phone = $settings->phone;
            $this->address = $settings->address;
            $this->website_url = $settings->website_url ?? '';
            $this->support_email = $settings->support_email ?? '';
            $this->support_phone = $settings->support_phone ?? '';
            $this->company_name = $settings->company_name ?? '';
            $this->company_logo = $settings->company_logo ?? '';
            $this->footer_text = $settings->footer_text ?? '';
            $this->meta_title = $settings->meta_title ?? '';
            $this->meta_description = $settings->meta_description ?? '';
            $this->meta_keywords = $settings->meta_keywords ?? '';
            $this->whatsapp = $settings->whatsapp ?? '';
            $this->telegram = $settings->telegram ?? '';
            $this->youtube = $settings->youtube ?? '';
            $this->tiktok = $settings->tiktok ?? '';
            $this->snapchat = $settings->snapchat ?? '';
            $this->pinterest = $settings->pinterest ?? '';
            $this->skype = $settings->skype ?? '';
            $this->fax = $settings->fax ?? '';
            $this->map_embed_url = $settings->map_embed_url ?? '';
            $this->social_links = $settings->social_links ?? [];
            $this->other = $settings->other ?? [];
        }
        $this->activeTab = 'contact';
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function save()
    {
        $this->validate([
            'company_logo' => $this->company_logo && is_object($this->company_logo)
                ? 'nullable|image|mimes:jpg,jpeg,png,svg|max:5120'
                : 'nullable',
        ]);
        $settings = GeneralSettingsModel::first() ?? new GeneralSettingsModel();
        $settings->email = $this->email;
        $settings->phone = $this->phone;
        $settings->address = $this->address;
        $settings->website_url = $this->website_url;
        $settings->support_email = $this->support_email;
        $settings->support_phone = $this->support_phone;
        $settings->company_name = $this->company_name;
        // Handle logo upload with Spatie Media Library
        if ($this->company_logo && is_object($this->company_logo)) {
            // Remove old logo and add new one
            $settings->clearMediaCollection('company_logo');
            $media = $settings->addMedia($this->company_logo->getRealPath())
                ->usingFileName($this->company_logo->getClientOriginalName())
                ->toMediaCollection('company_logo');
            $settings->company_logo = $media->getUrl();
        } else {
            // If string, just save as is (for legacy/seeded data)
            $settings->company_logo = $this->company_logo;
        }
        $settings->footer_text = $this->footer_text;
        $settings->meta_title = $this->meta_title;
        $settings->meta_description = $this->meta_description;
        $settings->meta_keywords = $this->meta_keywords;
        $settings->whatsapp = $this->whatsapp;
        $settings->telegram = $this->telegram;
        $settings->youtube = $this->youtube;
        $settings->tiktok = $this->tiktok;
        $settings->snapchat = $this->snapchat;
        $settings->pinterest = $this->pinterest;
        $settings->skype = $this->skype;
        $settings->fax = $this->fax;
        $settings->map_embed_url = $this->map_embed_url;
        $settings->social_links = $this->social_links;
        $settings->other = $this->other;
        $settings->save();
        $this->toast('Success', 'Settings updated successfully!', 'success');
        // Keep the current tab after save
        //$this->activeTab = $this->activeTab;
    }
    public function removeLogo()
    {
        $settings = GeneralSettingsModel::first();
        if ($settings) {
            $settings->clearMediaCollection('company_logo');
            $settings->company_logo = null;
            $settings->save();
        }
        $this->company_logo = null;
        $this->toast('Logo removed', 'The company logo has been removed.', 'info');
    }
    public function render()
    {
        return view('livewire.settings.general-settings');
    }
}
