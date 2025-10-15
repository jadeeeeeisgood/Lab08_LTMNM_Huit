@extends('layouts.app')

@section('content')

    {{-- Page title in card header now --}}
    @section('card-header')
        <h2 class="mb-0">Danh sách sản phẩm</h2>
    @endsection

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Tồn kho</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ number_format($p->price) }} đ</td>
                        <td>{{ $p->category->name ?? '' }}</td>
                        <td>{{ $p->stock ?? 0 }}</td>
                        <td>
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        {{ $products->links('pagination::bootstrap-4') }}
        <p class="mt-2 text-muted">Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
            {{ $products->total() }} results
        </p>
    </div>

@endsection