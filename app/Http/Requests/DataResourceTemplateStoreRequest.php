<?php

namespace App\Http\Requests;

use App\Data\ResourceTemplateData;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\WithData;

class DataResourceTemplateStoreRequest extends FormRequest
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
        return ResourceTemplateData::class;
    }
}
