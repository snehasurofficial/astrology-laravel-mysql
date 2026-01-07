<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PaymentGateway extends Model
{
    protected $fillable = [
        'gateway_name',
        'display_name',
        'is_active',
        'is_sandbox',
        'description',
        'credentials',
        'settings',
        'currency',
        'supported_currencies',
        'logo_url',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_sandbox' => 'boolean',
        'credentials' => 'encrypted:array',
        'settings' => 'array',
        'supported_currencies' => 'array',
    ];

    /**
     * Get the active payment gateways
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get payment gateway by name
     */
    public function scopeByName($query, string $name)
    {
        return $query->where('gateway_name', $name);
    }

    /**
     * Check if gateway is in production mode
     */
    public function isProduction(): bool
    {
        return !$this->is_sandbox;
    }

    /**
     * Get credential value
     */
    public function getCredential(string $key, $default = null)
    {
        return data_get($this->credentials, $key, $default);
    }

    /**
     * Get setting value
     */
    public function getSetting(string $key, $default = null)
    {
        return data_get($this->settings, $key, $default);
    }

    /**
     * Check if currency is supported
     */
    public function supportsCurrency(string $currency): bool
    {
        if (empty($this->supported_currencies)) {
            return true;
        }
        return in_array(strtoupper($currency), $this->supported_currencies);
    }
}
