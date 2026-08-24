<?php

namespace App\Rules;

use App\Models\UsernameHold;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class UsernameHoldAvailable implements DataAwareRule, ValidationRule
{
    protected array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (UsernameHold::isHeldForOtherEmail($value, $this->data['email'] ?? '')) {
            $fail('Username cannot be used.');
        }
    }
}
