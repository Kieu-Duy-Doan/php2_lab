@extends('layouts.admin')

@section('title')
    {{ $title }}
@endsection

@section('content')
    <form action="{{ route('customer/store') }}" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Tên khách hàng</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email khách hàng</label>
            <input type="text" class="form-control" id="email" name="email">
        </div>

        <div class="mb-3">
            <label for="phoneNumber" class="form-label">Số điện thoại khách hàng</label>
            <input type="text" class="form-control" id="phoneNumber" name="phoneNumber">
        </div>

        <div class="mb-3">
            <label for="birth" class="form-label">Ngày sinh khách hàng</label>
            <input type="date" class="form-control" id="birth" name="birth">
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Loại khách hàng</label>
            <select name="category_id" class="form-select">
                <option value="" selected>--Chọn loại khách hàng--</option>
                @foreach ($categories as $category)
                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-select" name="status">
                <option value="" selected>--Chọn trạng thái khách hàng--</option>
                <option value="1">Kích hoạt</option>
                <option value="0">Khóa</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="img" class="form-label">Ảnh khách hàng</label>
            <input class="form-control form-control-sm" id="img" type="file" name="img">
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="{{ route('customers') }}" class="btn btn-info">Quay lại trang chủ</a>
    </form>
@endsection
