<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddressBook extends Model
{
    public function country()
    {
        return $this->belongsTo(Country::class, 'billing_country', 'id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'billing_state', 'id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'billing_city', 'id');
    }

    public function shippingCountry()
    {
        return $this->belongsTo(Country::class, 'shipping_country', 'id');
    }

    public function shippingState()
    {
        return $this->belongsTo(State::class, 'shipping_state', 'id');
    }

    public function shippingCity()
    {
        return $this->belongsTo(City::class, 'shipping_city', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'address_book_id');
    }
}
