<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NumericValidationSecurityTest extends TestCase
{
    #[DataProvider('numericRules')]
    public function test_numeric_rules_reject_extreme_exponents(string $rule): void
    {
        foreach (['1e1001', '1e-1001', '1E1001', '1E-1001'] as $value) {
            $validator = Validator::make(
                ['amount' => $value, 'other' => 2],
                ['amount' => ['numeric', $rule], 'other' => ['numeric']],
            );

            $this->assertTrue($validator->fails(), $rule.': '.$value);
            $this->assertTrue($validator->errors()->has('amount'));
        }
    }

    public function test_numeric_rules_still_accept_normal_scientific_notation(): void
    {
        $validator = Validator::make(
            ['amount' => '2e1', 'lower' => 10, 'upper' => 30],
            ['amount' => ['numeric', 'multiple_of:2', 'gt:lower', 'gte:lower', 'lt:upper', 'lte:upper']],
        );

        $this->assertTrue($validator->passes());
    }

    /** @return array<string, array{string}> */
    public static function numericRules(): array
    {
        return [
            'multiple' => ['multiple_of:2'],
            'greater than' => ['gt:other'],
            'greater or equal' => ['gte:other'],
            'less than' => ['lt:other'],
            'less or equal' => ['lte:other'],
        ];
    }
}
