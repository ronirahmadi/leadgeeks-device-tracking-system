<?php

namespace App\Http\Requests\Api\V1\Lookup;

use App\Http\Requests\Api\ApiFormRequest;

class IndexLookupRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
