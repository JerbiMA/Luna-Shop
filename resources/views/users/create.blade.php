@extends('layouts.test')
@section('title') Ajout d'un utilisateur @endsection


@section('content')

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ajouter un utilisateur</h3>
                </div>
                <div class="card-body">
                        {!! Form::open(array('route' => 'users.store','method'=>'POST')) !!}
                            <div class="row clearfix">
                                <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nom:</label>
                                        {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                                    </div>
                                </div>

                                
                                    <div class="col-4 mx-3">
                                        <label for="multiselect4-filter">Role :</label>
                                        <div class="form-group multiselect_div">
                                            <select id="multiselect2" name="roles[]" class="multiselect multiselect-custom">
                                                @foreach($roles as $role)
                                                <option value="{{ $role }}">{{ $role}}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-10">
                                    <div class="form-group">
                                        <label for="email">E-mail:</label>
                                        {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-10">
                                    <div class="form-group">
                                        <label for="password">Mot de passe :</label>
                                        {!! Form::password('password', array('placeholder' => 'Password','class' => 'form-control')) !!}
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-10">
                                    <div class="form-group">
                                        <label for="confirm-password">Confirmer mot de passe :</label>
                                        {!! Form::password('confirm-password', array('placeholder' => 'Confirm Password','class' => 'form-control')) !!}
                                    </div>
                                </div>

                                


                                <!-- <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="roles">Role:</label>
                                        {!! Form::select('roles[]', $roles,[], array('class' => 'multiselect multiselect-custom', 'id' => 'multiselect2')) !!}
                                    </div>
                                </div> -->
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
