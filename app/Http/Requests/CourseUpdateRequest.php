<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('course.edit') === true;
    }

    public function rules(): array
    {
        $courseId = $this->route('course')->id;

        return [

            'course_category_id' => [
                'sometimes',
                'nullable',
                'exists:course_categories,id',
            ],

            'name' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'code' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'cricos' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'slug' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('courses', 'slug')
                    ->ignore($courseId),
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'price' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'sale_price' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'is_enrollment_open' => [
                'sometimes',
                'boolean',
            ],

            'duration' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'includes_cpr' => [
                'sometimes',
                'boolean',
            ],

            'thumbnail' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                'sometimes',
                'in:active,inactive',
            ],

            'includes' => [
                'sometimes',
                'array'
            ],

            'includes.*.title' => [
                'nullable',
                'string',
                'max:255'
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $price = $this->filled('price') ? $this->input('price') : $this->route('course')?->price;
            $salePrice = $this->input('sale_price');

            if (
                $this->exists('sale_price')
                && $salePrice !== null
                && $price !== null
                && (float) $salePrice > (float) $price
            ) {
                $validator->errors()->add('sale_price', 'The sale price must not be greater than the regular price.');
            }
        });
    }
}
