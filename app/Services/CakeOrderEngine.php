<?php

namespace App\Services;

use InvalidArgumentException;

class CakeOrderEngine
{
    /**
     * Centralized pricing matrix stored strictly in Paise integers (₹1 = 100 paise)
     * to eliminate floating-point precision drift during intermediate addition operations.
     */
    protected array $prices = [
        'sizes' => [
            '0.5' => 40000, 
            '1'   => 70000, 
            '2'   => 120000, 
            '3'   => 180000, 
            '5'   => 280000
        ],
        'flavors' => [
            'Vanilla'    => 0, 
            'Chocolate'  => 10000, 
            'Red Velvet' => 20000, 
            'Fruit'      => 25000
        ],
        'dietary' => [
            'None'    => 0, 
            'Eggless' => 15000, 
            'Vegan'   => 30000
        ],
        'finish' => [
            'Buttercream'  => 0, 
            'Whipped Cream'=> 10000, 
            'Fondant'      => 40000
        ],
        'addons' => [
            'message' => 5000,
            'candle'  => 1000 // Price per individual candle
        ]
    ];

    /**
     * Authoritative Server Validation Engine
     * Evaluates full configuration matrix against chronological cascading rules.
     */
    public function validateConfiguration(array $data): bool
    {
        $occasion = $data['occasion'] ?? null;
        $tiers    = $data['tiers'] ?? []; // Array of string representations: e.g. ['2', '3']
        $flavor   = $data['flavor'] ?? null;
        $dietary  = $data['dietary'] ?? null;
        $finish   = $data['finish'] ?? null;

        // Rule 1: Structural Tier Constraints based on Occasion
        if ($occasion !== 'Wedding' && count($tiers) > 1) {
            return false; // Multi-tier layouts unlocked exclusively for Wedding occasions
        }
        if ($occasion === 'Wedding' && (count($tiers) < 1 || count($tiers) > 4)) {
            return false; // Wedding configuration allows a range of 1 to 4 structural tiers
        }

        // Rule 2: Structural Size Permutations & Track Largest Tier Weight
        $maxSize = 0.0;
        foreach ($tiers as $size) {
            $sizeStr = (string)$size;
            $maxSize = max($maxSize, (float)$sizeStr);

            if ($occasion === 'Birthday'    && !in_array($sizeStr, ['0.5', '1', '2'])) return false;
            if ($occasion === 'Baby Shower' && !in_array($sizeStr, ['1', '2'])) return false;
            if ($occasion === 'Wedding'     && !in_array($sizeStr, ['2', '3', '5'])) return false;
        }

        // Rule 3: Flavor Dependency Constraints
        if ($occasion === 'Baby Shower' && $flavor === 'Red Velvet') {
            return false; // Red Velvet is completely excluded from Baby Showers
        }
        if ($flavor === 'Fruit' && $maxSize < 2.0) {
            return false; // Fruit flavor unlocked exclusively if at least one tier is >= 2 kg
        }

        // Rule 4: Dietary Cross-Field Validation Requirements
        if ($dietary === 'Vegan') {
            if ($flavor === 'Red Velvet')   return false; // Vegan option hides Red Velvet availability
            if ($finish === 'Buttercream') return false; // Vegan option completely disables Buttercream finishes
        }

        // Rule 5: Outer Coating Finish Boundary Conditions
        if ($finish === 'Fondant') {
            if ($occasion !== 'Wedding' && $maxSize < 2.0) {
                return false; // Fondant restricted to Weddings or single cakes weighing 2 kg or more
            }
            if (empty($data['color_theme'])) {
                return false; // Selecting a Fondant surface finish unlocks and mandates a Color Theme
            }
        }

        return true;
    }

    /**
     * Calculates precision pricing structures by parsing configuration maps.
     * Throws explicit validation failures if compromised configurations are submitted.
     */
    public function calculatePrice(array $data): array
    {
        if (!$this->validateConfiguration($data)) {
            throw new InvalidArgumentException("Provided parameter cluster fails constraint criteria evaluation mapping.");
        }

        $subtotal = 0;

        // 1. Compute Base Cumulative Value of Structural Tiers
        foreach ($data['tiers'] as $size) {
            $subtotal += $this->prices['sizes'][(string)$size] ?? 0;
        }

        // 2. Aggregate Core Ingredient Selections
        $subtotal += $this->prices['flavors'][$data['flavor']] ?? 0;
        $subtotal += $this->prices['dietary'][$data['dietary']] ?? 0;
        $subtotal += $this->prices['finish'][$data['finish']] ?? 0;

        // 3. Process Custom Structural Add-Ons
        if (!empty($data['has_message'])) {
            $subtotal += $this->prices['addons']['message'];
        }
        if (isset($data['candles_count'])) {
            $subtotal += ($data['candles_count'] * $this->prices['addons']['candle']);
        }

        // 4. Compute Tax Overhead using Standard Rounding Policies
        // Rounding Rule: Standard midpoint rounding on final aggregate paise integers to avoid compounding errors
        $gst = (int) round($subtotal * 0.18);
        $total = $subtotal + $gst;

        // Convert base integer structures back into floating-point numbers for consumer representation
        return [
            'subtotal' => $subtotal / 100,
            'gst'      => $gst / 100,
            'total'    => $total / 100,
        ];
    }
}
