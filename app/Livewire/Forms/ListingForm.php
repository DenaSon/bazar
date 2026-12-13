<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ListingForm extends Form
{
    public string $category_id = '';

    public string $province_id = '';

    public string $city_id = '';

    public string $area_id = '';

    public string $title = '';

    public string $description = '';

    public string $price_type = 'fixed';

    public string $price = '';

    public string $currency = '';

    public string $contact_phone = '';

    public string $contact_url = '';

    public bool $show_phone = false;

    public bool $show_contact_url = false;

    public array $attribute_values = [];
}
