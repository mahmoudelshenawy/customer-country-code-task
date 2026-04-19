<?php

namespace App\Http\Controllers\Client;

use App\Dtos\CountryNumberFilterDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerFilterRequest;
use App\Services\CustomerService;
use Exception;
use Illuminate\Http\Request;

class CountryCodeController extends Controller
{
    public function __construct(protected CustomerService $customerService) {}
    public function index(CustomerFilterRequest $request)
    {
        try {
            $data['countries'] = $this->customerService->listAllCountries();
            $data['customers'] = $this->customerService->listCustomers(new CountryNumberFilterDto(
                country: $request->country,
                status: $request->status
            ));
            return view('home', $data);
        } catch (\Throwable $th) {
            return view(400);
        }
    }
}
