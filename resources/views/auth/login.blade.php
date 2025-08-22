@extends('base')
@section('title', 'Login')


@section('content')
    <h1>Login</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('login.submit')}}" method="post" class="vstack gap-3" >


                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                    @error('email')
                        <div class="alert alert-danger"></div>{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                    @error('password')
                        <div class="alert alert-danger"></div>{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Se connecter</button>

            </form>
        </div>
    </div>
@endsection