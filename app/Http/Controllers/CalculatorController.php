<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCalculatorAnswersRequest;
use App\Models\ConditionQuestion;
use App\Models\ModelVariant;
use App\Models\Quote;
use App\Services\QuoteCalculator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function show(Request $request): View
    {
        $pageId = max(0, min(3, (int) $request->query('pageId', 0)));
        $variantId = (int) Session::get('calculator.variant_id');
        $variant = ModelVariant::query()->with('mobileModel.brand')->find($variantId);

        if (! $variant) {
            return view('calculator.start', [
                'variants' => ModelVariant::query()->with('mobileModel.brand')->where('is_active', true)->orderBy('name')->limit(50)->get(),
            ]);
        }

        $questions = $this->questionsForStep($pageId);
        $answers = Session::get('calculator.answers', []);

        return view('calculator.step', compact('pageId', 'variant', 'questions', 'answers'));
    }

    public function selectVariant(int $variant): RedirectResponse
    {
        $modelVariant = ModelVariant::query()->with('mobileModel.brand')->where('is_active', true)->findOrFail($variant);

        Session::put('calculator.variant_id', $modelVariant->id);
        Session::put('calculator.answers', []);

        return redirect()->route('calculator.show', ['pageId' => 0]);
    }

    public function save(SaveCalculatorAnswersRequest $request, int $pageId): RedirectResponse
    {
        $answers = Session::get('calculator.answers', []);

        foreach ($request->validated('answers') as $questionId => $optionId) {
            $answers[(int) $questionId] = (int) $optionId;
        }

        Session::put('calculator.answers', $answers);

        if ($request->boolean('back')) {
            return redirect()->route('calculator.show', ['pageId' => max(0, $pageId - 1)]);
        }

        if ($pageId < 3) {
            return redirect()->route('calculator.show', ['pageId' => $pageId + 1]);
        }

        return redirect()->route('calculator.calculate');
    }

    public function calculate(QuoteCalculator $calculator): RedirectResponse
    {
        $variantId = (int) Session::get('calculator.variant_id');
        $answers = Session::get('calculator.answers', []);

        if (! $variantId || empty($answers)) {
            return redirect()->route('calculator.show', ['pageId' => 0])
                ->withErrors(['calculator' => 'Please complete the device condition questions.']);
        }

        try {
            $quote = $calculator->calculate($variantId, $answers);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('calculator.show', ['pageId' => 3])
                ->withErrors(['calculator' => 'Unable to calculate the quote. Please try again.']);
        }

        Session::put('calculator.quote_id', $quote->id);

        return redirect()->route('quote.details', ['quote' => $quote->uuid]);
    }

    public function quote(string $quote): View
    {
        $quote = Quote::query()
            ->where('uuid', $quote)
            ->with(['variant.mobileModel.brand', 'answers.question', 'answers.option', 'priceBreakdowns'])
            ->firstOrFail();

        if ($quote->expires_at && $quote->expires_at->isPast()) {
            return view('calculator.expired', compact('quote'));
        }

        return view('calculator.quote', compact('quote'));
    }

    public function recalculate(): RedirectResponse
    {
        Session::forget(['calculator.quote_id', 'calculator.answers']);

        return redirect()->route('calculator.show', ['pageId' => 0]);
    }

    private function questionsForStep(int $pageId): Collection
    {
        return ConditionQuestion::query()
            ->with(['options' => fn ($options) => $options->where('is_active', true)->orderBy('sort_order')])
            ->where('step_number', $pageId + 1)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
