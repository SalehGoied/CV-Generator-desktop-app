<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $linkRules = [
            '.*.links' => ['nullable', 'array'],
            '.*.links.*.label' => ['nullable', 'string', 'max:255'],
            '.*.links.*.url' => ['nullable', 'string', 'max:2048'],
        ];

        return [
            'title' => ['required', 'string', 'max:255'],
            'template' => ['required', 'string', Rule::in(array_keys(config('cv.templates', [])))],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:2000'],
            'summary' => ['nullable', 'string', 'max:8000'],
            'linkedin' => ['nullable', 'string', 'max:500'],
            'github' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'string', 'max:500'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['nullable', 'string', 'max:200'],
            'experience' => ['nullable', 'array'],
            'experience.*.title' => ['nullable', 'string', 'max:255'],
            'experience.*.company' => ['nullable', 'string', 'max:255'],
            'experience.*.period' => ['nullable', 'string', 'max:255'],
            'experience.*.description' => ['nullable', 'string', 'max:8000'],
            ...$this->prefixedRules('experience', $linkRules),
            'education' => ['nullable', 'array'],
            'education.*.degree' => ['nullable', 'string', 'max:255'],
            'education.*.school' => ['nullable', 'string', 'max:255'],
            'education.*.year' => ['nullable', 'string', 'max:50'],
            'education.*.description' => ['nullable', 'string', 'max:8000'],
            ...$this->prefixedRules('education', $linkRules),
            'projects' => ['nullable', 'array'],
            'projects.*.title' => ['nullable', 'string', 'max:255'],
            'projects.*.description' => ['nullable', 'string', 'max:8000'],
            'projects.*.url' => ['nullable', 'string', 'max:2048'],
            ...$this->prefixedRules('projects', $linkRules),
            'others' => ['nullable', 'array'],
            'others.*.title' => ['nullable', 'string', 'max:255'],
            'others.*.body' => ['nullable', 'string', 'max:8000'],
            ...$this->prefixedRules('others', $linkRules),
        ];
    }

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    private function prefixedRules(string $prefix, array $rules): array
    {
        $out = [];

        foreach ($rules as $key => $value) {
            $out[$prefix.$key] = $value;
        }

        return $out;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for this CV.',
            'full_name.required' => 'Please enter your full name.',
            'template.in' => 'Please choose a valid template.',
        ];
    }
}
