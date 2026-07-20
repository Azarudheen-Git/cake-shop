<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCakeOrderRequest;
use App\Services\CakeOrderEngine;
use App\Models\CakeOrder;
use Illuminate\Http\Request;

class CakeOrderController extends Controller {
    protected CakeOrderEngine $engine;

    public function __construct(CakeOrderEngine $engine) {
        $this->engine = $engine;
    }

    public function create() {
        return view('cake_configurator');
    }

    public function calculateLivePrice(Request $request) {
        if (!$this->engine->validateConfiguration($request->all())) {
            return response()->json(['error' => 'Invalid combination selected'], 422);
        }

        $pricing = $this->engine->calculatePrice($request->all());
        return response()->json($pricing);
    }

    public function store(StoreCakeOrderRequest $request) {
        $data = $request->validated();
        $pricing = $this->engine->calculatePrice($data);
        $order = CakeOrder::create(array_merge($data, [
            'subtotal_paise' => (int)($pricing['subtotal'] * 100),
            'gst_paise'      => (int)($pricing['gst'] * 100),
            'total_paise'    => (int)($pricing['total'] * 100),
        ]));

        return back()->with('success', 'Order #' . $order->id . ' placed successfully! Total Paid: ₹' . $pricing['total']);
    }
}
