@extends('layouts.admin')

@section('content')
    <a href="{{ route('category/create') }}" class="btn btn-info">Thêm mới +</a>

    @if (isset($_SESSION['flash']['msg']))
        <div class="alert alert-success mt-5" role="alert">
            {{ $_SESSION['flash']['msg'] }}
        </div>

        @php
            unset($_SESSION['flash']['msg']);
        @endphp
    @endif

    @if (isset($_SESSION['flash']['error']))
        <div class="alert alert-danger mt-5" role="alert">
            {{ $_SESSION['flash']['error'] }}
        </div>

        @php
            unset($_SESSION['flash']['error']);
        @endphp
    @endif

    <table class="table">
        <thead>
            <tr>
                <th scope="col">STT</th>
                <th scope="col">Tên</th>
                <th scope="col">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $index => $category)
                <tr>
                    <td>{{ $category['id'] }}</td>
                    <td>{{ $category['name'] }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('category/show/' . $category['id']) }}"
                            role="button">Xem</a>
                        <a class="btn btn-warning" href="{{ route('category/edit/' . $category['id']) }}"
                            role="button">Sửa</a>
                        <a class="btn btn-danger" href="{{ route('category/delete/' . $category['id']) }}" role="button"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này')">Xóa</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
