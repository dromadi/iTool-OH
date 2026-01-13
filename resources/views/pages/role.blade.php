@extends('layouts.app')

@php
    use App\Services\FakeData;
@endphp

@section('content')
    <div class="role-header">Role</div>

    @if (!$canView)
        <div class="alert alert-danger mt-3 mb-0">Access denied</div>
    @else
        <div class="table-responsive mt-3">
            <table class="table table-bordered table-sm table-role align-middle mb-0">
                <thead>
                    <tr>
                        <th>Katagori</th>
                        <th>Menu</th>
                        @foreach ($roles as $role)
                            <th>{{ $role['label'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissionRows as $row)
                        <tr>
                            <td>{{ $row['category'] }}</td>
                            <td>{{ $row['menu'] }}</td>
                            @foreach ($roles as $role)
                                <td class="text-center">
                                    @if (FakeData::can($row['permission'], $role['key']))
                                        <span class="role-yes">yes</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
