<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Base FormRequest untuk endpoint API: otorisasi ditangani middleware auth/ownership
abstract class ApiFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
