<?php

namespace App\Services;

use App\Dtos\CountryNumberFilterDto;
use App\Models\Country;
use App\Models\Customer;

class CustomerService
{
    public function listAllCountries()
    {
        try {
            return Country::query()->get(['id', 'name']);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    public function listCustomers(CountryNumberFilterDto $dto)
    {
        try {
            return Customer::query()
                ->with('country')
                ->when($dto->country, fn($q) => $q->whereHas(
                    'country',
                    fn($q) => $q->where('id', $dto->country)
                ))
                ->when($dto->status, fn($q) => $q->where('status', $dto->status))
                ->paginate($dto->rowsPerPage)
                ->withQueryString();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
