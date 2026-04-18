@extends('backend.layouts.app')

@section('title','Permission Group List')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-shield-quarter fs-4"></i>
            <h5 class="mb-0">Permission Groups List</h5>
        </div>

        @can('permission category.create')
            <a href="{{route('permission-group.create')}}" class="btn btn-add"><i class="bx bx-plus"></i>Add New</a>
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
                            <th>Permission Group Name</th>
                            <th>Created</th>
                            @canany(['permission category.delete','permission category.edit'])
                                <th width="18%" class="text-center">Action</th>
                            @endcanany
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($groupNames as $index => $groupName)
                            <tr>
                                <td>{{ $groupNames->firstItem() + $index }}</td>
                                <td>{{ $groupName->name }}</td>
                                <td>{{ $groupName->created_at->format('d, M Y') }}</td>
                                @canany(['permission category.delete','permission category.edit'])
                                <td class="text-center">
                                    @can('permission category.edit')
                                        <a href="{{ route('permission-group.edit', $groupName->id) }}"
                                        class="btn btn-sm btn-warning">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                    @endcan

                                    @can('permission category.delete')
                                        <form action="{{ route('permission-group.destroy', $groupName->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure want to delete {{$groupName->name}} ?')">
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
                    {{ $groupNames->onEachSide(1)->links() }}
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