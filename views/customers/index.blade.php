@extends('layouts.admin')

@section('content')
    <a href="{{ route('customer/create') }}" class="btn btn-info">Thêm mới +</a>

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
            @foreach ($customers as $index => $customer)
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
                        <a class="btn btn-primary" href="{{ route('customer/show/' . $customer['id']) }}"
                            role="button">Xem</a>
                        <a class="btn btn-warning" href="{{ route('customer/edit/' . $customer['id']) }}"
                            role="button">Sửa</a>
                        <a class="btn btn-danger" href="{{ route('customer/delete/' . $customer['id']) }}" role="button"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này')">Xóa</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
