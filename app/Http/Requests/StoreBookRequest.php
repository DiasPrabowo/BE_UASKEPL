<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'author' => 'required|min:3',
        ];
    }
}
