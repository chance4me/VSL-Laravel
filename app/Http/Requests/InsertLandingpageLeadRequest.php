<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class InsertLandingpageLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $first = $this->input('first_name');
        if (is_string($first)) {
            $first = strip_tags($first);
            $first = preg_replace('/\s+/u', ' ', trim($first));
            $first = rtrim($first, ".,");
            $this->merge(['first_name' => $first]);
        }
    }


    public function rules(): array
    {
        return [
            'first_name' => [
                'bail',
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[\p{L}\p{N}\s\'\.\-]+$/u',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Invalid input.',
            'first_name.string'   => 'Invalid input.',
            'first_name.min'      => 'Invalid input.',
            'first_name.max'      => 'Invalid input.',
            'first_name.regex'    => 'Invalid input.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        \Log::warning('InsertLandingpageLeadRequest: first_name validation failed', [
            'first_name' => $this->input('first_name'),
            'ip'         => $this->ip(),
            'user_agent' => $this->userAgent(),
            'url'        => $this->fullUrl(),
            'referer'    => $this->header('referer'),
            'errors'     => $validator->errors()->all(),
        ]);
        throw new HttpResponseException(response('', 419));
    }
}
