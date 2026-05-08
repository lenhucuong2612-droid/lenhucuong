<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Thông tin liên hệ</title>
    <style>
        .container{
            max-width: 800px;
            margin: 0 auto;
            background-color: #eee;
            padding:40px;
            border-radius: 10px;
        }
        h1{
            font-size: 20px;
            color: #000;
            font-weight: bold;
            margin: 0 0;
            text-align: center;
        }
        ul,li{
            list-style: none;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="wrap-email">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1>TẠO TOUR THEO YÊU CẦU RIÊNG</h1>
                    <ul>
                        @if($contact->name)
                        <li>Họ tên: {{ $contact->name }}</li>
                        @endif
                        @if($contact->email)
                        <li>Email: {{ $contact->email }}</li>
                        @endif

                        @if($contact->phone)
                        <li>Số điện thoại: {{ $contact->phone }}</li>
                        @endif
                        @if($contact->address_detail)
                        <li>Các yêu cầu thêm của khách hàng: {{ $contact->address_detail }}</li>
                        @endif
                        {{-- <li> {!! $contact->content !!}</li> --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
