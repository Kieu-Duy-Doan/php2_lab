@extends('layouts.admin')

@section('title')
    {{ $title }}
@endsection

@section('content')
    @if (isset($_SESSION['flash']['error']))
        <div class="alert alert-danger" role="alert">
            {{ $_SESSION['flash']['error'] }}
        </div>

        @php
            unset($_SESSION['flash']['error']);
        @endphp
    @endif

    @if (isset($_SESSION['flash']['msg']))
        <div class="alert alert-warning" role="alert">
            {{ $_SESSION['flash']['msg'] }}
        </div>

        @php
            unset($_SESSION['flash']['msg']);
        @endphp
    @endif
    <a href="{{ route('categories') }}" class="btn btn-info">Quay lại trang chủ</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">STT</th>
                <th scope="col">Tên</th>
                <th scope="col">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @if (count($category) > 0)
                <tr>
                    <td>{{ $category['id'] }}</td>
                    <td>{{ $category['name'] }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('category/show/' . $category['id']) }}"
                            role="button">Xem</a>
                        <a class="btn btn-warning" href="{{ route('category/edit/' . $category['id']) }}"
                            role="button">Sửa</a>
                        <a class="btn btn-danger" href="{{ route('category/delete/' . $category['id']) }}"
                            role="button">Xóa</a>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="3">Không tìm thấy khách hàng nào</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
