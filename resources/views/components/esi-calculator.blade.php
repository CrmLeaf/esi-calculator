@props([
    'action' => null,
    'method' => 'post',
    'defaults' => [],
    'input' => [],
    'result' => null,
    'error' => null,
    'heading' => 'ESI Calculator',
    'tagline' => 'ESI employee and employer contributions for any wage.',
    'showWorking' => true,
])

<section class="crmleaf-tool crmleaf-tool--esi-calculator" data-crmleaf-tool="esi-calculator">
    <header class="crmleaf-tool__header">
        <h2 class="crmleaf-tool__heading">{{ $heading }}</h2>
        <p class="crmleaf-tool__tagline">{{ $tagline }}</p>
    </header>

    @if ($error)
        <p class="crmleaf-tool__error" role="alert">{{ $error }}</p>
    @endif

    <form class="crmleaf-tool__form"
          method="{{ strtolower($method) === 'get' ? 'get' : 'post' }}"
          action="{{ $action }}"
          data-crmleaf-form>
        @if (strtolower($method) !== 'get')
            @csrf
        @endif

        <label class="crmleaf-field">
            <span>Monthly gross wages</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="gross_wages" value="{{ old('gross_wages', $input['gross_wages'] ?? ($defaults['gross_wages'] ?? '')) }}" required>
        </label>

        <label class="crmleaf-field crmleaf-field--bool">
            <input type="hidden" name="disabled" value="0">
            <input type="checkbox" name="disabled" value="1" @checked(old('disabled', $input['disabled'] ?? ($defaults['disabled'] ?? false)))>
            <span>Employee with a disability</span>
            <small>Raises the wage limit to ₹25,000.</small>
        </label>

        <label class="crmleaf-field">
            <span>Average daily wage</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="average_daily_wage" value="{{ old('average_daily_wage', $input['average_daily_wage'] ?? ($defaults['average_daily_wage'] ?? '')) }}">
            <small>Below the exemption limit the employee share is nil while the employer share continues.</small>
        </label>

        <label class="crmleaf-field crmleaf-field--bool">
            <input type="hidden" name="continuing_from_prior_period" value="0">
            <input type="checkbox" name="continuing_from_prior_period" value="1" @checked(old('continuing_from_prior_period', $input['continuing_from_prior_period'] ?? ($defaults['continuing_from_prior_period'] ?? false)))>
            <span>Already contributing this period</span>
        </label>

        <label class="crmleaf-field">
            <span>Rates as on</span>
            <input type="date" name="as_of" value="{{ old('as_of', $input['as_of'] ?? ($defaults['as_of'] ?? '')) }}">
        </label>

        <input type="hidden" name="tool" value="esi-calculator">

        <div class="crmleaf-tool__actions">
            <button type="submit" class="crmleaf-tool__submit">Calculate</button>
        </div>
    </form>

    {{-- The client-side path writes its answer here; the server-side path fills it below. --}}
    <div class="crmleaf-tool__output" data-crmleaf-output hidden></div>

    @if ($result)
        <div class="crmleaf-tool__result">
            <p class="crmleaf-tool__explain"><code>{{ $result->explain() }}</code></p>

            <table class="crmleaf-tool__figures">
                <tbody>
                @foreach ($result->toArray() as $key => $value)
                    @continue(is_array($value) || str_ends_with((string) $key, '_formatted'))
                    <tr>
                        <th scope="row">{{ ucfirst(str_replace('_', ' ', (string) $key)) }}</th>
                        <td>{{ $result->toArray()[$key.'_formatted'] ?? (is_bool($value) ? ($value ? 'Yes' : 'No') : $value) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            @if ($showWorking && count($result->steps()))
                <details class="crmleaf-tool__working" open>
                    <summary>How this was worked out</summary>
                    <ol>
                        @foreach ($result->steps() as $step)
                            <li>
                                <span class="crmleaf-step__label">{{ $step->label }}</span>
                                @if ($step->amount)
                                    <span class="crmleaf-step__amount">{{ $step->amount->format() }}</span>
                                @endif
                                @if ($step->formula)
                                    <code class="crmleaf-step__formula">{{ $step->formula }}</code>
                                @endif
                                @if ($step->citation)
                                    <small class="crmleaf-step__citation">{{ $step->citation }}</small>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </details>
            @endif

            @if (count($result->citations()))
                <ul class="crmleaf-tool__citations">
                    @foreach ($result->citations() as $citation)
                        <li>{{ $citation }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</section>
