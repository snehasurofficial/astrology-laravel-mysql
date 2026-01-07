<?php

namespace App\Services;

use App\Models\PaymentGateway;
use Illuminate\Support\Collection;

class PaymentGatewayService
{
    /**
     * Get all active payment gateways
     */
    public function getActiveGateways(): Collection
    {
        return PaymentGateway::active()->get();
    }

    /**
     * Get a specific gateway by name
     */
    public function getGateway(string $gatewayName): ?PaymentGateway
    {
        return PaymentGateway::byName($gatewayName)->first();
    }

    /**
     * Get an active gateway by name
     */
    public function getActiveGateway(string $gatewayName): ?PaymentGateway
    {
        return PaymentGateway::byName($gatewayName)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Check if a gateway is active
     */
    public function isGatewayActive(string $gatewayName): bool
    {
        return PaymentGateway::byName($gatewayName)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get gateway credentials
     */
    public function getCredentials(string $gatewayName): ?array
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->credentials;
    }

    /**
     * Get a specific credential value
     */
    public function getCredential(string $gatewayName, string $key, $default = null)
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->getCredential($key, $default);
    }

    /**
     * Check if gateway is in sandbox mode
     */
    public function isSandbox(string $gatewayName): bool
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->is_sandbox ?? true;
    }

    /**
     * Check if gateway is in production mode
     */
    public function isProduction(string $gatewayName): bool
    {
        return !$this->isSandbox($gatewayName);
    }

    /**
     * Get the default currency for a gateway
     */
    public function getCurrency(string $gatewayName): string
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->currency ?? 'USD';
    }

    /**
     * Check if a gateway supports a specific currency
     */
    public function supportsCurrency(string $gatewayName, string $currency): bool
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->supportsCurrency($currency) ?? false;
    }

    /**
     * Get supported currencies for a gateway
     */
    public function getSupportedCurrencies(string $gatewayName): array
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->supported_currencies ?? [];
    }

    /**
     * Get gateway settings
     */
    public function getSettings(string $gatewayName): ?array
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->settings;
    }

    /**
     * Get a specific setting value
     */
    public function getSetting(string $gatewayName, string $key, $default = null)
    {
        $gateway = $this->getGateway($gatewayName);
        return $gateway?->getSetting($key, $default);
    }

    /**
     * Update gateway status
     */
    public function toggleGateway(string $gatewayName, bool $status): bool
    {
        $gateway = $this->getGateway($gatewayName);
        
        if (!$gateway) {
            return false;
        }

        $gateway->update(['is_active' => $status]);
        return true;
    }

    /**
     * Get the primary (first active) payment gateway
     */
    public function getPrimaryGateway(): ?PaymentGateway
    {
        return PaymentGateway::active()->first();
    }

    /**
     * Get gateways that support a specific currency
     */
    public function getGatewaysByCurrency(string $currency): Collection
    {
        return PaymentGateway::active()
            ->get()
            ->filter(fn($gateway) => $gateway->supportsCurrency($currency));
    }
}
