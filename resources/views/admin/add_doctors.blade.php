@extends('admin.main')

@section('add_doctors')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Adicionar Doctores</h4>
                <form class="forms-sample" method="post" action="{{route('create_doctors')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="exampleInputName1">Nome</label>
                        <input type="text" class="form-control" name="doctor_name" id="exampleInputName1"
                            placeholder="Nome do doctor">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail3">Telefone</label>
                        <input type="text" name="doctor_phone" class="form-control" id="exampleInputEmail3"
                            placeholder="Telefone">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword4">Especialidade</label>
                        <input type="text" name="speciality" class="form-control" id="exampleInputPassword4"
                            placeholder="Especialidade">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword4">Número do quarto</label>
                        <input type="text" name="room_number" class="form-control" id="exampleInputPassword4"
                            placeholder="Ex: 4">
                    </div>
                    {{-- <div class="form-group">
                        <label for="exampleSelectGender">Gender</label>
                        <select class="form-control" name="doctor_name" id="exampleSelectGender">
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </div>--}}
                    <div class="form-group">
                        <label>Foto do Doctor</label>
                        <input type="file" name="doctor_image" class="file-upload-default">
                        <div class="input-group col-xs-12">
                            <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                            </span>
                        </div>
                    </div>
                    {{--<div class="form-group">
                        <label for="exampleInputCity1">City</label>
                        <input type="text" name="doctor_name" class="form-control" id="exampleInputCity1"
                            placeholder="Location">
                    </div>--}}
                    <button type="submit" class="btn btn-primary mr-2">Cadastrar</button>
                    <button class="btn btn-dark">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
@endsection