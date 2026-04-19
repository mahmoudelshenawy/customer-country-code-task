<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\Customer;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:normalize-customers')]
#[Description('Normalize the table customers to add country code, country name and status')]
class NormalizeCustomersTableCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $validationRules = [
            '237' => ['country' => 'Cameroon',   'regex' => '/^\(237\) ?[2368]\d{7,8}$/'],
            '251' => ['country' => 'Ethiopia',   'regex' => '/^\(251\) ?[1-59]\d{8}$/'],
            '212' => ['country' => 'Morocco',    'regex' => '/^\(212\) ?[5-9]\d{8}$/'],
            '258' => ['country' => 'Mozambique', 'regex' => '/^\(258\) ?[28]\d{7,8}$/'],
            '256' => ['country' => 'Uganda',     'regex' => '/^\(256\) ?\d{9}$/'],
        ];

        $countryCache = [];
        foreach ($validationRules as $code => $rule) {
            $country = Country::firstOrCreate(
                ['code' => $code],
                ['name' => $rule['country']]
            );
            $countryCache[$code] = $country->id;
        }

        Customer::query()->chunkById(500, function ($customers) use ($validationRules, $countryCache) {
            $updates = [];

            foreach ($customers as $customer) {
                $phone = $customer->phone;

                preg_match('/^\((\d+)\)/', $phone, $matches);
                $country_code = $matches[1] ?? null;

                if (!$country_code || !isset($validationRules[$country_code])) {
                    echo "ID {$customer->id} | Phone: {$phone} | Unknown country code\n";
                    continue;
                }

                $rule      = $validationRules[$country_code];
                $is_valid  = (bool) preg_match($rule['regex'], $phone);

                echo "ID {$customer->id} | {$rule['country']} | Phone: {$phone} | " . ($is_valid ? 'Valid' : 'Invalid') . "\n";

                $updates[] = [
                    'id'         => $customer->id,
                    'country_id' => $countryCache[$country_code],
                    'status'     => $is_valid ? 1 : 2,
                ];
            }

            if (!empty($updates)) {
                foreach ($updates as $update) {
                    Customer::where('id', $update['id'])
                        ->update([
                            'country_id' => $update['country_id'],
                            'status'     => $update['status'],
                        ]);
                }
            }
        });
    }
}
