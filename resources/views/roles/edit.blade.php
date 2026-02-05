@extends('layouts.test')
@section('title') Modification d'un role @endsection

@section('content')
<div class="section-body">
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Modifier un role</h3>
                    </div>
                    <div class="card-body">
                        {!! Form::model($role, ['method' => 'PATCH','route' => ['roles.update', $role->id]]) !!}
                            <div class="row clearfix">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Enter Name']) !!}
                                    </div>
                                </div>
                            </div>
                            <div class="row clearfix">
                                <div class="col-6">
                                    <label for="permission">Permission:</label>
                                    <div class="form-group multiselect_div">
                                        <select id="multiselect4-filter" name="permission[]" class="multiselect multiselect-custom msc" multiple="multiple">
                                            @foreach($permission as $value)
                                                <option value="{{ $value->id }}" {{ in_array($value->id, $rolePermissions) ? 'selected' : '' }}>{{ $value->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix">
                                            <button type="submit" class="btn btn-primary float-left mt-3">Valider</button>
                                            
                                        </div>
                        {!! Form::close() !!}
                        @if (count($errors) > 0)
                            <div class="alert alert-danger mt-3">
                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/multi-select/0.9.12/js/jquery.multi-select.min.js"></script>
<script>
    $(document).ready(function() {
        $('#multiselect4-filter').multiSelect();
    });
</script>
@endsection
