@extends('layouts.wrapper-admin', ['title' => 'Layout'])

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Add Layout</h1>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <row>
                    <div class="w-25">
                        <form method="post" action="{{ route('admin.layout.store') }}">
                            @csrf
                            <div class="card-body pl-0">
                                <!-- Layout Name -->
                                <div class="form-group">
                                    <label>Layout Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Layout name"
                                        value="{{ old('name') }}">
                                    @error('name')
                                        <div class="text-danger">This field is required</div>
                                    @enderror
                                </div>

                                <!-- View Key -->
                                <div class="form-group">
                                    <label>View Key</label>
                                    <input type="text" class="form-control" name="view_key"
                                        placeholder="e.g. homepage_v1" value="{{ old('view_key') }}">
                                    @error('view_key')
                                        <div class="text-danger">This field is required</div>
                                    @enderror
                                </div>

                                <!-- Is Active -->
                                <div class="form-group form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                        value="1" {{ old('is_active') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Set as Active</label>
                                </div>
                            </div>
                            <input type="submit" class="btn btn-primary" value="Add">
                        </form>
                    </div>
                </row>
            </div>
        </section>
    </div>
@endsection
