@extends('backend.layouts.app')

@section('title','Permission Edit')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-lock-alt fs-4"></i>
            <h5 class="mb-0">Permission Edit</h5>
        </div>

        <div class="btn-group">
            <a href="{{route('permissions.index')}}" class="btn btn-back">Back</a>
        </div>

    </div>

    <x-alert/>
    
    <div class="card border-top border-0 border-4 border-info">
        <div class="card-body">
            <div class="p-4 rounded">

                <form action="{{route('permissions.update', $permission->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <label for="group" class="col-sm-3 col-form-label">Permission Group : </label>
                        <div class="col-sm-9">
                            <div class="mb-2">
                                <select name="group_id"
                                        class="form-select single-select @error('group_id') is-invalid @enderror">
                                    @foreach ($groupNames as $group)
                                        <option value="{{ $group->id }}"
                                            {{ old('group_id', $permission->group_id) == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('group_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="name" class="col-sm-3 col-form-label">Permission Group Name : </label>
                        <div class="col-sm-9">
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $permission->name) }}" placeholder="Enter permission name" autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                            <button type="submit" class="btn update-btn">Update</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@push('style')
<style>
    .update-btn {
        background: linear-gradient(135deg, #1cc88a, #4e73df);
        border: none;
        color: #fff !important;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 8px;
        transition: 0.3s;
    }
    .update-btn:hover {
        background: linear-gradient(135deg, #17a673, #2e59d9);
        color: #fff !important;
        transform: translateY(-1px);
    }

    .btn-back {
        background: linear-gradient(135deg, #ddb609, #e38f2e);
        color: #fff !important;
        border-radius: 6px;
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #c9a400, #d27103);
        color: #fff !important;
    }
</style>
@endpush