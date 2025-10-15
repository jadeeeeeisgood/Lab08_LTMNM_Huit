@extends('layouts.app')

@section('content')
    @section('card-header')
        <h2 class="mb-0">Sản phẩm có giá &gt; 100000</h2>
    @endsection

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Tồn kho</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ number_format($p->price) }} đ</td>
                        <td>{{ $p->category->name ?? '' }}</td>
                        <td>{{ $p->stock ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection