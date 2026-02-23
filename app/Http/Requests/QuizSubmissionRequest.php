<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:50',
            'dateOfBirth' => 'required|date|before:today|after:1900-01-01',
            'timeOfBirth' => 'required|date_format:H:i',
            'birthLocation' => 'required|array',
            'birthLocation.name' => 'required|string|min:3',
            'birthLocation.lat' => 'required|numeric|between:-90,90',
            'birthLocation.lng' => 'required|numeric|between:-180,180',
            'gender' => 'required|in:male,female,other',
            'concern' => 'required|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 2 characters',
            'name.max' => 'Name must not exceed 50 characters',
            'dateOfBirth.required' => 'Date of birth is required',
            'dateOfBirth.date' => 'Date of birth must be a valid date',
            'dateOfBirth.before' => 'Date of birth cannot be in the future',
            'dateOfBirth.after' => 'Date of birth must be after 1900',
            'timeOfBirth.required' => 'Time of birth is required',
            'timeOfBirth.date_format' => 'Time of birth must be in HH:mm format',
            'birthLocation.required' => 'Birth location is required',
            'birthLocation.name.required' => 'Birth location name is required',
            'birthLocation.name.min' => 'Birth location name must be at least 3 characters',
            'birthLocation.lat.required' => 'Birth location latitude is required',
            'birthLocation.lat.numeric' => 'Birth location latitude must be a number',
            'birthLocation.lat.between' => 'Birth location latitude must be between -90 and 90',
            'birthLocation.lng.required' => 'Birth location longitude is required',
            'birthLocation.lng.numeric' => 'Birth location longitude must be a number',
            'birthLocation.lng.between' => 'Birth location longitude must be between -180 and 180',
            'gender.required' => 'Gender is required',
            'gender.in' => 'Gender must be male, female, or other',
            'concern.required' => 'Concern is required',
        ];
    }
}
