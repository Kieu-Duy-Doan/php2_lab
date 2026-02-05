@php
    $currentPath = $_SERVER['REQUEST_URI'];
@endphp

<div class="bg-dark text-white">
    <header class="container d-flex flex-wrap justify-content-center py-3 mb-4">
        <a href="{{ route('customers') }}"
            class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
            <span class="fs-4 text-white">PHP2</span>
        </a>

        <ul class="nav nav-pills">
            <li class="nav-item">
                <a href="{{ route('customers') }}"
                    class="nav-link text-white {{ $currentPath == '/php2_practice/customers' ? 'active' : '' }}">
                    Quản lý khách hàng
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('categories') }}"
                    class="nav-link text-white {{ $currentPath == '/php2_practice/categories' ? 'active' : '' }}">
                    Quản lý danh mục
                </a>
            </li>
        </ul>
    </header>
</div>
