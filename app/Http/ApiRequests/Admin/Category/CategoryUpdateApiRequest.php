<?php

//namespace App\Http\Requests\Admin\User;
namespace App\Http\ApiRequests\Admin\Category;

//use Illuminate\Foundation\Http\FormRequest;
use App\RestfulApi\ApiFormRequest;
use App\Rules\CategoryRule;
use Illuminate\Validation\Rule;
class CategoryUpdateApiRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //return false;
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categoryId = $this->route('category')?->id ?? $this->route('category');
		
		return CategoryRule::rules([
            'parent_id' => ['nullable', 'integer', Rule::notIn([$categoryId])],
            'slug' => ['required','string','max:255','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('categories', 'slug')->ignore($categoryId),
            ],
        ]);
    }
    public function messages(): array
    {
        return [
            'slug.required' => 'The slug is required.',
            'slug.regex' => 'The slug must be in English and can only contain lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This slug is already in use for another product.',
        ];
    }
}
