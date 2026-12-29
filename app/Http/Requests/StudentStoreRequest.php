<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('student.create') === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:201'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:50'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'string', 'max:20'],
            'usi' => ['required', 'string', 'max:255'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'slot_id' => ['required', 'integer', Rule::exists('course_slots', 'id')->where(fn ($query) => $query->where('course_id', $this->input('course_id')))],
            'payment_method' => ['required', Rule::in(['visa', 'mastercard', 'bank_transfer', 'cash'])],
            'voucher_code' => ['nullable', 'string', 'max:255'],
        ];
    }
}
