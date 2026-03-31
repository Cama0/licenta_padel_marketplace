<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BuybackRequest;
use App\Models\EvaluationOption;
use App\Models\PadelRacket;
use Illuminate\Http\Request;

class BuybackController extends Controller
{
    // Public: calculează prețul estimat (fără a salva)
    public function calculatePrice(Request $request)
    {
        $validated = $request->validate([
            'padel_racket_id' => 'required|exists:padel_rackets,id',
            'selected_option_ids' => 'required|array|min:1',
            'selected_option_ids.*' => 'exists:evaluation_options,id',
        ]);

        $racket = PadelRacket::findOrFail($validated['padel_racket_id']);
        $options = EvaluationOption::whereIn('id', $validated['selected_option_ids'])->get();

        $price = $this->computePrice($racket->base_buyback_price, $options);

        return response()->json([
            'racket' => $racket->load('brand'),
            'base_price' => $racket->base_buyback_price,
            'deductions' => $options->map(fn ($opt) => [
                'label' => $opt->label,
                'type' => $opt->price_modifier_type,
                'value' => $opt->price_modifier_value,
                'amount' => $opt->price_modifier_type === 'percentage'
                    ? round($racket->base_buyback_price * $opt->price_modifier_value / 100, 2)
                    : $opt->price_modifier_value,
            ]),
            'offered_price' => $price,
        ]);
    }

    // Auth: utilizatorul trimite cerere de buyback
    public function store(Request $request)
    {
        $validated = $request->validate([
            'padel_racket_id' => 'required|exists:padel_rackets,id',
            'selected_option_ids' => 'required|array|min:1',
            'selected_option_ids.*' => 'exists:evaluation_options,id',
        ]);

        $racket = PadelRacket::findOrFail($validated['padel_racket_id']);
        $options = EvaluationOption::whereIn('id', $validated['selected_option_ids'])->get();

        $offeredPrice = $this->computePrice($racket->base_buyback_price, $options);

        $buybackRequest = BuybackRequest::create([
            'user_id' => $request->user()->id,
            'padel_racket_id' => $racket->id,
            'offered_price' => $offeredPrice,
            'status' => 'pending',
        ]);

        // Salvează răspunsurile
        foreach ($validated['selected_option_ids'] as $optionId) {
            $buybackRequest->answers()->create([
                'evaluation_option_id' => $optionId,
            ]);
        }

        return response()->json(
            $buybackRequest->load(['padelRacket.brand', 'selectedOptions.criterion']),
            201
        );
    }

    // Auth: utilizatorul își vede cererile
    public function myRequests(Request $request)
    {
        $requests = BuybackRequest::with(['padelRacket.brand', 'selectedOptions'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($requests);
    }

    // Admin: listare toate cererile
    public function adminIndex(Request $request)
    {
        $query = BuybackRequest::with(['user', 'padelRacket.brand', 'selectedOptions.criterion']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15))
        );
    }

    // Admin: vizualizare detaliu cerere
    public function adminShow(BuybackRequest $buybackRequest)
    {
        return response()->json(
            $buybackRequest->load(['user', 'padelRacket.brand', 'selectedOptions.criterion'])
        );
    }

    // Admin: actualizare status cerere
    public function adminUpdate(Request $request, BuybackRequest $buybackRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected,completed',
            'admin_notes' => 'nullable|string',
        ]);

        $buybackRequest->update($validated);

        return response()->json(
            $buybackRequest->load(['user', 'padelRacket.brand', 'selectedOptions.criterion'])
        );
    }

    // Algoritmul de calcul preț
    private function computePrice(float $basePrice, $options): float
    {
        $finalPrice = $basePrice;

        foreach ($options as $option) {
            if ($option->price_modifier_type === 'percentage') {
                $finalPrice += $basePrice * $option->price_modifier_value / 100;
            } else {
                $finalPrice += $option->price_modifier_value;
            }
        }

        return max(round($finalPrice, 2), 0);
    }
}
