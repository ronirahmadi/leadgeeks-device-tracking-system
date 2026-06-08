<?php

namespace App\Http\Requests\Api\V1\Device;

use App\Http\Requests\Api\ApiFormRequest;
use App\Http\Requests\Concerns\ValidatesDeviceFilters;

class IndexDeviceRequest extends ApiFormRequest
{
    use ValidatesDeviceFilters;

    public function rules(): array
    {
        return array_merge($this->deviceFilterRules(), [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
    }
}
