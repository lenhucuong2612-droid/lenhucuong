<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ValidateEditCategoryPost extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if (auth()->guard('admin')->check()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rule = [
            "order" => "nullable|numeric",
            "avatar_path" => "mimes:jpeg,jpg,png,svg,webp|nullable|file|max:3000",
            "icon_path" => "mimes:jpeg,jpg,png,svg,webp|nullable|file|max:3000",
            "active" => "required",
        ];
        $langConfig = config('languages.supported');
        $langDefault = config('languages.default');

        foreach ($langConfig as $key => $value) {
            $arrConlai = $langConfig;
            unset($arrConlai[$key]);
            $keyConlai = array_keys($arrConlai);
            $keyConlai = collect($keyConlai);

            $stringKey = $keyConlai->map(function ($item, $key) {
                return "slug_" . $item;
            });
            $stringKey = $stringKey->implode(', ');
            $idPro = request()->route()->parameter('id');
            $pro = \App\Models\CategoryPost::find($idPro)->translationsLanguage($key)->first();
            $keyLang = \App\Models\CategoryPost::find($idPro)->key($key)->first();
            $id = optional($keyLang)->id;
            $rule['name_' . $key] = "required|min:3|max:250";
            $rule['slug_' . $key] = [
                "required",
                'different:' . $stringKey,
                Rule::unique("App\Models\Key", 'slug')->ignore($id, 'id'),
            ];
            $rule['title_seo_'.$key]="nullable|min:1|max:191";
            $rule['description_seo_'.$key]="nullable|min:1|max:191";
            $rule['keyword_seo_'.$key]="nullable|min:1|max:191";
        }
        return $rule;
    }

    public function messages()
    {
        return     [
            "name.required" => "Tên danh mục bài viết không được để trống",
            "name.min" => "Tên danh mục bài viết phải lớn hơn 3 kí tự",
            "name.max" => "Tên danh mục bài viết phải nhỏ hơn 250 kí tự",
            "slug.required" => "Url không được để trống",
            "slug.unique" => "Url đã tồn tại",
            "icon.mimes" => "Định dạng icon phải thuộc các loại sau jpeg,jpg,png,svg,webp",
            "icon_path.max" => "Dung lượng ảnh icon phải nhỏ hơn 3mb",
            "avatar.mimes" => "Định dạng ảnh đại diện phải thuộc các loại sau jpeg,jpg,png,svg,webp",
            "avatar_path.max" => "Dung lượng ảnh đại diện phải nhỏ hơn < 3mb",
            "active.required" => "active category is required",
            "checkrobot.accepted" => "checkrobot category is accepted",
        ];
    }
}
