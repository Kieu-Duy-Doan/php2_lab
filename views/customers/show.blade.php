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
    <a href="{{ route('customers') }}" class="btn btn-info">Quay lại trang chủ</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">STT</th>
                <th scope="col">Tên</th>
                <th scope="col">Ảnh</th>
                <th scope="col">Email</th>
                <th scope="col">Số điện thoại</th>
                <th scope="col">Ngày sinh</th>
                <th scope="col">Trạng thái</th>
                <th scope="col">Loại khách hàng</th>
                <th scope="col">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @if (count($customer) > 0)
                <tr>
                    <td>{{ $customer['id'] }}</td>
                    <td>{{ $customer['name'] }}</td>
                    <td>
                        <img src="{{ file_url($customer['img']) }}" alt="{{ $customer['name'] }} " width="100px"
                            height="100px">
                    </td>
                    <td>{{ $customer['email'] }}</td>
                    <td>{{ $customer['phoneNumber'] }}</td>
                    <td>{{ date('d/m/Y', strtotime($customer['birth'])) }}</td>
                    <td>{{ $customer['status'] == 1 ? 'Hoạt động' : 'Khóa' }}</td>
                    <td>{{ $customer['category_name'] }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('product/show/' . $customer['id']) }}"
                            role="button">Xem</a>
                        <a class="btn btn-warning" href="{{ route('product/edit/' . $customer['id']) }}"
                            role="button">Sửa</a>
                        <a class="btn btn-danger" href="{{ route('product/delete/' . $customer['id']) }}"
                            role="button">Xóa</a>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="9">Không tìm thấy khách hàng nào</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
