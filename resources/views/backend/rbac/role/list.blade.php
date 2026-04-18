@extends('backend.layouts.app')

@section('title','Roles List')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-lock fs-4"></i>
            <h5 class="mb-0">Roles List</h5>
        </div>

        @can('role.create')
            <a href="{{route('roles.create')}}" class="btn btn-add"><i class="bx bx-plus"></i> Add New</a>
        @endcan

    </div>

    <x-alert/>
    
    <div class="card custom-card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>

                        <tr>
                            <th width="8%">#</th>
                            <th>User Roles</th>
                            <th>Created</th>
                            @canany(['role.edit','role.delete'])
                                <th width="15%" class="text-center">Action</th>
                            @endcanany
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($roles as $index => $role)
                            <tr>
                                <td>{{ $roles->firstItem() + $index }}</td>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->created_at->format('d, M Y') }}</td>
                                @canany(['role.edit','role.delete'])
                                <td class="text-center">
                                    @can('role.edit')
                                        <a href="{{ route('roles.edit', $role->id) }}"
                                        class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                    @endcan
                                    @can('role.delete')
                                    <form action="{{ route('roles.destroy', $role->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure want to delete {{$role->name}} ?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                                @endcanany
                            </tr>
                        @endforeach

                    </tbody>
                    
                </table>
                <div class="mt-3 d-flex justify-content-end">
                    {{ $roles->onEachSide(1)->links() }}
                </div>
            </div>

        </div>
    </div>
@endsection

@push('style')
<style>
    .btn-add {
        background: linear-gradient(135deg, #1cc88a, #4e73df);
        border: none;
        color: #fff !important;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 8px;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #17a673, #2e59d9);
        color: #fff !important;
        transform: translateY(-1px);
    }

    .pagination .page-link {
        border-radius: 6px;
        margin: 0 3px;
        color: #4e73df;
        border: none;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
    }

    .pagination .page-link:hover {
        background: rgba(78, 115, 223, 0.1);
    }
</style>
@endpush