@extends('layouts.wrapper-admin', ['title' => 'Layout'])

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Layout</h1>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <row>
                    <div class="w-25">
                        <form method="post" action="{{ route('admin.layout.update', $layout->id) }}">
                            @csrf
                            @method('patch')
                            <div class="card-body pl-0">

                                <!-- Layout name -->
                                <div class="form-group">
                                    <label>Layout Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ old('name', $layout->name) }}" placeholder="Enter layout name">
                                    @error('name')
                                        <div class="text-danger">This field is required</div>
                                    @enderror
                                </div>

                                <!-- View key -->
                                <div class="form-group">
                                    <label>View Key</label>
                                    <input type="text" class="form-control" name="view_key"
                                        value="{{ old('view_key', $layout->view_key) }}" placeholder="Enter view key">
                                    @error('view_key')
                                        <div class="text-danger">This field is required</div>
                                    @enderror
                                </div>

                                <!-- Active checkbox -->
                                <div class="form-group form-check">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', $layout->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>

                            </div>
                            <input type="submit" class="btn btn-primary" value="Update">
                        </form>
                    </div>
                </row>
            </div>
        </section>
    </div>
@endsection
