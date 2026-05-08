<?php

namespace App\Http\Requests\Admin\Hotel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\CheckIfFieldGreater0;
class ValidateEditOrderHotel extends FormRequest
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
        return [
            "name"=>"required|min:1|max:191",
            'email' => ['required', 'string', 'email', 'max:191'],
            "phone" => ['required', 'regex:/[0-9]{10,11}/'],
            "date_start"=>['required', 'after:yesterday'],
            "date_end"=>['required', 'after:date_start'],
            "rank"=>'required',
            "bed"=>'required',
            "price"=>['required','integer'],
            "quantity"=> [
                'required',
                'integer',
            ],
        ];
    }
    public function messages()
    {
        return [
            "name.required"=>"Họ tên là trường bắt buộc",
            "name.min"=>"Họ tên > 1",
            "name.max"=>"Họ tên < 191",
            "email.required"=>"Email là trường bắt buộc",
            "email.string"=>"Email là 1 chuỗi",
            "email.email"=>"Email không đúng định dạng",
            "email.max"=>"Email < 191",

            "phone.required"=>"Số điện thoại là trường bắt buộc",
            "phone.regex"=>"Số điện thoại không đúng định dạng",

            "date_start.required"=>"Ngày đặt là trường bắt buộc",
            "date_start.after"=>"Ngày đặt phải từ hôm nay",
            "date_end.required"=>"Ngày trả phòng là trường bắt buộc",
            "date_end.after"=>"Ngày trả phòng phải sau ngày đặt phòng",

            "rank.required"=>"Hạng phòng là trường bắt buộc",
            "rank.exists"=>"Hạng phòng không tồn tại",
            "bed.required"=>"Loại giường là trường bắt buộc",
            "bed.exists"=>"Loại giường không tồn tại",
            "quantity.integer"=>"Số phòng là dạng số",
            "quantity.min"=>"Số phòng phải lớn hơn 1",
        ];
    }
}
