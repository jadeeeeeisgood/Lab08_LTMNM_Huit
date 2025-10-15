@extends('layouts.app')

@section('content')
    @section('card-header')
        <h2 class="mb-0">Số sản phẩm theo danh mục</h2>
    @endsection

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Số sản phẩm</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->description }}</td>
                        <td>{{ $c->products_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection