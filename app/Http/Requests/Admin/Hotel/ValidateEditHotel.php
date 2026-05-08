<?php

namespace App\Http\Requests\Admin\Hotel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ValidateEditHotel extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if(auth()->guard('admin')->check()){
            return true;
        }else{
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
        $id=request()->route()->parameter('id');
        $rule = [
            "name" => "required|min:1|max:191",
            "slug" => [
                "required",
                "min:1",
                "max:191",
                Rule::unique("App\Models\Hotel", 'slug')->ignore($id)
            ],
            "avatar"=>"mimes:jpeg,jpg,png,svg|nullable",
            "category_id"=>['required','exists:App\Models\CategoryHotel,id'],
            "active"=>"required",
            "title_seo"=>"nullable|min:1|max:191",
            "description_seo"=>"nullable|min:1|max:191",
            "keyword_seo"=>"nullable|min:1|max:191",
        ];


        // $supplier_idOption = request()->input('supplier_idOption') ?? [];
        // foreach ($supplier_idOption as $key => $value) {
        //         $rule['supplier_idOption.' . $key] = 'required|exists:App\Models\Supplier,id';
        //         $rule['slugOption.' . $key] = 'required';
        //         $rule['priceOption.' . $key] = 'required|numeric';
        // }


        // $supplier_idOptionOld = request()->input('supplier_idOptionOld') ?? [];
        // foreach ($supplier_idOptionOld as $key => $value) {
        //         $rule['supplier_idOptionOld.' . $key] = 'required|exists:App\Models\Supplier,id';
        //         $rule['slugOptionOld.' . $key] = 'required';
        //         $rule['priceOptionOld.' . $key] = 'required|numeric';
        // }
        return $rule;
    }
    public function messages()
    {
        return [
            "masp.required"=>"Mã khách sạn là trường bắt buộc",
            "masp.min"=>"Mã khách sạn > 1",
            "masp.max"=>"Mã khách sạn < 191",
            "masp.unique"=>"Mã khách sạn đã tồn tại",
            "name.required"=>"Tên khách sạn là trường bắt buộc",
            "name.min"=>"Tên khách sạn > 1",
            "name.max"=>"Tên khách sạn < 191",
            "slug.required"=>"Đường dẫn khách sạn là trường bắt buộc",
            "slug.unique"=>"Đường dẫn khách sạn đã tồn tại",
            "price"=>"Giá là trường bắt buộc",
           // "sale"=>"sale là trường bắt buộc",
            //"hot"=>"hot là trường bắt buộc",
            // "pay"=>"pay là trường bắt buộc",
            // "number"=>"number là trường bắt buộc",
            // "warranty"=>"hot là trường bắt buộc",
            // "view"=>"hot là trường bắt buộc",
            "avatar.mimes"=>"Ảnh đại diện phải là định dạng jpeg,jpg,png,svg",
            "active.required"=>"Active là trường bắt buộc",
            "category_id.required"=>"Danh mục khách sạn là trường bắt buộc",
            "category_id.exists"=>"Danh mục khách sạn không tồn tại",
           // "checkrobot.accepted"=>"checkrobot product is accepted",
        ];
    }
}
