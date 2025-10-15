@extends('layouts.app')

@section('content')
    @section('card-header')
        <h2 class="mb-0">Danh sách sinh viên và số môn đã đăng ký</h2>
    @endsection

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Số môn đã đăng ký</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->email }}</td>
                        <td>{{ $s->courses_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection