@extends('layouts.test')
@section('title') Ajout d'un role @endsection


@section('content')

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ajouter un role</h3>
                </div>
                <div class="card-body">
                        <form method="POST" action="{{ route('roles.store') }}" id="roleForm">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="name">Nom:</label>
                                        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Enter Name']) !!}
                                    </div>
                                </div>
                                </div>
                             
                                <div class="row clearfix">
                                <div class="col-6">
                                    <label for="permission">Permissions :</label>
                                    <div class="form-group multiselect_div">
                                        <select id="multiselect4-filter" name="permission[]" class="multiselect multiselect-custom msc" multiple="multiple">
                                            @foreach($permission as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                </div>

                            
                                <div class="clearfix">
                                            <button type="submit" class="btn btn-primary float-left mt-3">Valider</button>
                                            
                                        </div>
                        </form>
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
