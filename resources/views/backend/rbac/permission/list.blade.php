@extends('backend.layouts.app')

@section('title','Permission List')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-lock-alt fs-4"></i>
            <h5 class="mb-0">Permissions List</h5>
        </div>

        @can('permission.create')
            <a href="{{route('permissions.create')}}" class="btn btn-add"><i class="bx bx-plus"></i> Add New</a>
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
                            <th>Permission Name</th>
                            <th>Group</th>
                            <th>Created</th>
                            @canany(['permission.edit','permission.delete'])
                                <th width="18%" class="text-center">Action</th>
                            @endcanany
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($permissions as $index => $permission)
                            <tr>
                                <td>{{ $permissions->firstItem() + $index }}</td>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->group?->name ?? 'No Group' }}</td>
                                <td>{{ $permission->created_at->format('d, M Y') }}</td>
                                @canany(['permission.edit','permission.delete'])
                                <td class="text-center">
                                    @can('permission.edit')
                                        <a href="{{ route('permissions.edit', $permission->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                    @endcan
                                    @can('permission.delete')
                                    <form action="{{ route('permissions.destroy', $permission->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure want to delete {{$permission->name}} ?')">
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
                    {{ $permissions->onEachSide(1)->links() }}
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