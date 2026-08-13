<?php

declare(strict_types=1);

namespace Crmleaf\Payroll\Tools\EsiCalculator\Http\Requests;

use Crmleaf\Payroll\Money;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the wire input for ESI Calculator and turns it into named arguments
 * for Crmleaf\Payroll\Calculators\EsiCalculator::calculate().
 *
 * Optional fields that were not sent are left out of the payload entirely
 * rather than passed as null, so the calculator's own documented defaults apply
 * and there is exactly one place each default is written down.
 */
final class EsiCalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        if (!$this->submitted()) {
            return [];
        }

        return [
            'gross_wages' => ['required', 'numeric', 'min:0'],
            'disabled' => ['nullable', 'boolean'],
            'average_daily_wage' => ['nullable', 'numeric', 'min:0'],
            'continuing_from_prior_period' => ['nullable', 'boolean'],
            'as_of' => ['nullable', 'date'],
        ];
    }

    /**
     * Named arguments for EsiCalculator::calculate().
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        /** @var array<string, mixed> $input */
        $input = $this->validated();

        $payload = [
            'grossWages' => Money::fromRupees((float) $input['gross_wages']),
        ];

        if (array_key_exists('disabled', $input) && $input['disabled'] !== null) {
            $payload['disabled'] = (bool) $input['disabled'];
        }

        if (array_key_exists('average_daily_wage', $input) && $input['average_daily_wage'] !== null) {
            $payload['averageDailyWage'] = Money::fromRupees((float) $input['average_daily_wage']);
        }

        if (array_key_exists('continuing_from_prior_period', $input) && $input['continuing_from_prior_period'] !== null) {
            $payload['continuingFromPriorPeriod'] = (bool) $input['continuing_from_prior_period'];
        }

        if (array_key_exists('as_of', $input) && $input['as_of'] !== null) {
            $payload['asOf'] = new \DateTimeImmutable((string) $input['as_of']);
        }

        return $payload;
    }

    /**
     * A bare GET renders an empty form; everything else is a submission.
     */
    public function submitted(): bool
    {
        return $this->isMethod('post') || $this->expectsJson() || $this->query->count() > 0;
    }
}
