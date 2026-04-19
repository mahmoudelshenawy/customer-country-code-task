<?php

use App\Models\Country;
use App\Models\Customer;


it('renders the home view with countries and customers', function () {

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertViewIs('home');
    $response->assertViewHas('countries');
    $response->assertViewHas('customers');
});


it('returns all customers when no filters are applied', function () {
    $total    = Customer::count();
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertViewHas('customers', fn($customers) => $customers->total() === $total);
});

it('paginates customers correctly', function () {
    $response = $this->get('/');

    $response->assertViewHas('customers', fn($customers) => $customers->perPage() === 10);
});

it('filters customers by country', function () {
    $country  = Country::first();
    $expected = Customer::where('country_id', $country->id)->count();

    $response = $this->get(route('home', ['country' => $country->id]));

    $response->assertStatus(200);
    $response->assertViewHas('customers', fn($customers) => $customers->total() === $expected);
});


it('filters customers by valid status', function () {
    $expected = Customer::where('status', 1)->count();

    $response = $this->get(route('home', ['status' => 1]));

    $response->assertStatus(200);
    $response->assertViewHas('customers', fn($customers) => $customers->total() === $expected);
});

it('filters customers by invalid status', function () {
    $expected = Customer::where('status', 2)->count();

    $response = $this->get(route('home', ['status' => 2]));

    $response->assertStatus(200);
    $response->assertViewHas('customers', fn($customers) => $customers->total() === $expected);
});

it('filters customers by country and status combined', function () {
    $country  = Country::first();
    $expected = Customer::where('country_id', $country->id)->where('status', 1)->count();

    $response = $this->get(route('home', ['country' => $country->id, 'status' => 1]));

    $response->assertStatus(200);
    $response->assertViewHas('customers', fn($customers) => $customers->total() === $expected);
});
