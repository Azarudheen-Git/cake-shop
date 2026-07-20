<?php

namespace App\Http\Requests;

use App\Services\CakeOrderEngine;
use Illuminate\Foundation\Http\FormRequest;

class StoreCakeOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Set to true to allow standard form submission access.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the authoritative base validation rules that apply to the request payload.
     * Evaluates core structures, array counts, string limits, and input types.
     */
    public function rules(): array
    {
        return [
            'occasion'      => 'required|string|in:Birthday,Baby Shower,Wedding',
            'tiers'         => 'required|array|min:1|max:4',
            'tiers.*'       => 'required|string|in:0.5,1,2,3,5',
            'flavor'        => 'required|string|in:Vanilla,Chocolate,Red Velvet,Fruit',
            'dietary'       => 'required|string|in:None,Eggless,Vegan',
            'finish'        => 'required|string|in:Buttercream,Whipped Cream,Fondant',
            'color_theme'   => 'nullable|string|required_if:finish,Fondant|max:255',
            'has_message'   => 'boolean',
            'message_text'  => 'nullable|string|max:30|required_if:has_message,true',
            'candles_count' => 'required|integer|min:0|max:50',
        ];
    }

    /**
     * Configure the validator instance.
     * Plugs into the post-validation hook to evaluate the domain rule matrix
     * using the centralized engine before saving data to the database.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Only run the complex rule matrix if standard data structures pass validation
            if ($validator->errors()->isEmpty()) {
                $engine = new CakeOrderEngine();
                
                if (!$engine->validateConfiguration($this->all())) {
                    $validator->errors()->add(
                        'configuration', 
                        'The submitted option combination violates core business logic matrix rules.'
                    );
                }
            }
        });
    }

    /**
     * Custom error messages for specific rule violations.
     */
    public function messages(): array
    {
        return [
            'color_theme.required_if'  => 'A specific Color Theme is required when selecting a Fondant finish.',
            'message_text.required_if' => 'The message text field is required when the cake message add-on is enabled.',
            'message_text.max'         => 'The custom cake text message cannot exceed 30 characters.',
            'candles_count.max'        => 'The maximum allowed candle count add-on allocation is 50.',
        ];
    }
}
