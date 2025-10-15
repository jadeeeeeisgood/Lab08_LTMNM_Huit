@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Danh sách sinh viên và các môn học đã đăng ký</h2>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>STT</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Môn học</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $s)
                    <tr>
                        <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->email }}</td>
                        <td>
                            @foreach($s->courses as $c)
                                <span>{{ $c->title }}</span>@if(!$loop->last), @endif
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        {{ $students->links('pagination::bootstrap-4') }}
        <p class="mt-2 text-muted">Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of
            {{ $students->total() }} results</p>
    </div>

@endsection