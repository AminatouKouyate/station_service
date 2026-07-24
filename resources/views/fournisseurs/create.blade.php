@extends('adminlte::page')

@section('title', 'Ajouter un Fournisseur')

@section('content_header')
    <h1>Ajouter un Fournisseur</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Nouveau Fournisseur</h3>
                </div>
                <form action="{{ route('fournisseurs.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <x-form-input name="nom" label="Nom" required />
                        <x-form-input name="contact" label="Contact" />
                        <x-form-input name="telephone" label="Téléphone" />
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('fournisseurs.index') }}" class="btn btn-default">Annuler</a>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
