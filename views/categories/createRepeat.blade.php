@extends('layouts.admin')

@section('title')
    {{ $title }}
@endsection

@section('content')
    <form action="{{ route('category/store') }}" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Tên danh mục</label>
            <input type="text" class="form-control {{ isset($errors['name']) ? 'is-invalid' : '' }}" id="name"
                name="name">
            @if (isset($errors['name']))
                <div class="invalid-feedback">{{ $errors['name'] }}</div>
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="{{ route('categories') }}" class="btn btn-info">Quay lại trang chủ</a>
    </form>
@endsection
