@extends('layouts.admin')

@section('title')
    {{ $title }}
@endsection

@section('content')
    <form action="{{ route('customer/update') }}" method="POST" enctype="multipart/form-data">
        <input hidden type="text" class="form-control" id="id" name="id" value="{{ $data['id'] }}">
        <div class="mb-3">
            <label for="name" class="form-label">Tên khách hàng</label>
            <input type="text" class="form-control {{ isset($errors['name']) ? 'is-invalid' : '' }}" id="name"
                name="name" value="{{ $data['name'] }}">
            @if (isset($errors['name']))
                <div class="invalid-feedback">{{ $errors['name'] }}</div>
            @endif
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email khách hàng</label>
            <input type="text" class="form-control {{ isset($errors['email']) ? 'is-invalid' : '' }}" id="email"
                name="email" value="{{ $data['email'] }}">
            @if (isset($errors['email']))
                <div class="invalid-feedback">{{ $errors['email'] }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="phoneNumber" class="form-label">Số điện thoại khách hàng</label>
            <input type="text" class="form-control {{ isset($errors['phoneNumber']) ? 'is-invalid' : '' }}"
                id="phoneNumber" name="phoneNumber" value="{{ $data['phoneNumber'] }}">
            @if (isset($errors['phoneNumber']))
                <div class="invalid-feedback">{{ $errors['phoneNumber'] }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="birth" class="form-label">Ngày sinh khách hàng</label>
            <input type="date" class="form-control {{ isset($errors['birth']) ? 'is-invalid' : '' }}" id="birth"
                name="birth" value="{{ $data['birth'] }}">
            @if (isset($errors['birth']))
                <div class="invalid-feedback">{{ $errors['birth'] }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Loại khách hàng</label>
            <select name="category_id" class="form-select {{ isset($errors['category_id']) ? 'is-invalid' : '' }}">
                <option value="">--Chọn loại khách hàng--</option>
                @foreach ($categories as $category)
                    <option {{ $data['category_id'] == $category['id'] ? 'selected' : '' }} value="{{ $category['id'] }}">
                        {{ $category['name'] }}
                    </option>
                @endforeach
            </select>
            @if (isset($errors['category_id']))
                <div class="invalid-feedback">{{ $errors['category_id'] }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-select {{ isset($errors['status']) ? 'is-invalid' : '' }}" name="status">
                <option value="">--Chọn trạng thái khách hàng--</option>
                <option {{ $data['status'] == 1 ? 'selected' : '' }} value="1">Kích hoạt</option>
                <option {{ $data['status'] == 0 ? 'selected' : '' }} value="0">Khóa</option>
            </select>
            @if (isset($errors['status']))
                <div class="invalid-feedback">{{ $errors['status'] }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="img" class="form-label">Ảnh khách hàng</label>
            <input class="form-control form-control-sm" id="img" type="file" name="img">
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('customers') }}" class="btn btn-info">Quay lại trang chủ</a>
    </form>
@endsection
