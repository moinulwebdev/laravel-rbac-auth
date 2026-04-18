@extends('backend.layouts.app')

@section('title','User List')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-user fs-4"></i>
            <h5 class="mb-0">User List</h5>
        </div>

        @can('user.create')
            <a href="{{ route('users.create') }}" class="btn btn-add"><i class="bx bx-plus"></i> Add New</a>
        @endcan

    </div>

    <x-alert/>
    
    <div class="card custom-card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle custom-table mb-0">
                    <thead>
                        <tr>
                            <th width="8%">#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Created</th>
                            @canany(['user.edit','user.delete'])
                                <th width="15%" class="text-center">Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d, M Y') }}</td>
                            @canany(['user.edit','user.delete'])
                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    @can('user.edit')
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    @endcan

                                    @can('user.delete')
                                    <form action="{{ route('users.destroy', $user->id) }}"  method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete {{ $user->name }}?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                    @endcan

                                </div>

                            </td>
                            @endcanany
                        </tr>
                        @endforeach
                    </tbody>
                    
                </table>
                <div class="mt-3 d-flex justify-content-end">
                    {{ $users->onEachSide(1)->links() }}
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