<?php

namespace App\Http\Requests;

use App\Models\Student;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'batch_id' => ['required', 'integer', 'exists:batches,id'],
            'name' => ['required', 'string', 'max:255', $this->uniqueNameAndEmail(...)],
            'email' => ['required', 'email', 'max:255'],
            'contact_no' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['batch_id' => 'batch'];
    }

    private function uniqueNameAndEmail(string $attribute, mixed $value, Closure $fail): void
    {
        $email = $this->input('email');

        if (! is_string($value) || ! is_string($email)) {
            return;
        }

        if (Student::duplicateExists($value, $email, $this->route('student')?->id)) {
            $fail('A student with this name and email is already registered.');
        }
    }
}
