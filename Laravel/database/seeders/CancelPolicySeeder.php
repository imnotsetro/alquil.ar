<?php

namespace Database\Seeders;

use App\Models\CancelPolicy;
use Illuminate\Database\Seeder;

class CancelPolicySeeder extends Seeder
{
    public function run(): void
    {
        CancelPolicy::create([
            'name'                  => 'Completa',
            'percent_return'        => 1.0,
            'requires_amount_input' => false,
        ]);

        CancelPolicy::create([
            'name'                  => 'Parcial',
            'percent_return'        => 0.0,
            'requires_amount_input' => true,
        ]);

        CancelPolicy::create([
            'name'                  => 'Nula',
            'percent_return'        => 0.0,
            'requires_amount_input' => false,
        ]);
    }
}
