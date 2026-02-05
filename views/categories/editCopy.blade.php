@extends('layouts.admin')

@section('title')
    {{ $title }}
@endsection

@section('content')
    <form action="{{ route('category/update') }}" method="POST" enctype="multipart/form-data">
        <input hidden type="text" class="form-control" id="id" name="id" value="{{ $data['id'] }}">
        <div class="mb-3">
            <label for="name" class="form-label">Tên khách hàng</label>
            <input type="text" class="form-control {{ isset($errors['name']) ? 'is-invalid' : '' }}" id="name"
                name="name" value="{{ $data['name'] }}">
            @if (isset($errors['name']))
                <div class="invalid-feedback">{{ $errors['name'] }}</div>
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('categories') }}" class="btn btn-info">Quay lại trang chủ</a>
    </form>
@endsection
