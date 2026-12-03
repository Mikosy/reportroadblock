<?php

namespace App\Http\Requests;

use App\Enums\ActorType;
use App\Enums\ArmedStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'reporter_phone' => preg_replace('/[\s\-().]+/', '', (string) $this->input('reporter_phone')),
            'vehicle_plate' => $this->filled('vehicle_plate') ? trim((string) $this->input('vehicle_plate')) : null,
            'latitude' => $this->filled('latitude') ? $this->input('latitude') : null,
            'longitude' => $this->filled('longitude') ? $this->input('longitude') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_phone' => ['required', 'regex:/^(?:\+?234|0)[789][01]\d{8}$/'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => [
                'required', 'integer',
                Rule::exists('lgas', 'id')->where('state_id', $this->input('state_id')),
            ],
            'road_name' => ['required', 'string', 'max:150'],
            'landmark' => ['required', 'string', 'max:150'],
            'armed_status' => ['required', Rule::enum(ArmedStatus::class)],
            'actors' => ['nullable', 'array', 'max:4'],
            'actors.*' => ['distinct', Rule::enum(ActorType::class)],
            'reported_case_type' => ['nullable', Rule::in(array_keys(config('jrb.case_types')))],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'vehicle_plate' => ['nullable', 'string', 'max:12'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'evidence' => ['nullable', 'array', 'max:3'],
            'evidence.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'string'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_phone.regex' => 'Enter a valid Nigerian mobile number, e.g. 0803 555 4471.',
            'lga_id.exists' => 'Select an LGA that belongs to the chosen State.',
            'consent.accepted' => 'You must agree before submitting.',
            'evidence.*.max' => 'Each file must be 10 MB or smaller.',
            'evidence.*.mimes' => 'Only JPG, PNG or PDF files are allowed.',
        ];
    }
}