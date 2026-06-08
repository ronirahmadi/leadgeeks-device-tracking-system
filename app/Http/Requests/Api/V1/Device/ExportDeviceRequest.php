<?php

namespace App\Http\Requests\Api\V1\Device;

use App\Http\Requests\Api\ApiFormRequest;
use App\Http\Requests\Concerns\ValidatesDeviceFilters;

class ExportDeviceRequest extends ApiFormRequest
{
    use ValidatesDeviceFilters;

    public function rules(): array
    {
        return $this->deviceFilterRules();
    }
}
