<?php

namespace App\Http\Requests;

use App\Data\ResourceData;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\WithData;

class ResourceUpdateRequest extends FormRequest
{
    use WithData;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public static function dataClass(): string
    {
        return ResourceData::class;
    }
}
