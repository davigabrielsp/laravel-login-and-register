@extends('layouts.default');
@section('title', 'Login')
@section('content')
<main class="mt-5">
    <container>
        <row class="justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center">Login</div>
                    <div class="card body">
                        <form action="{{ route('login.post') }}" method="post">
                            @csrf
                            <div class="form-group mb-3 mt-3">
                                <input type="email" name="email" placeholder="Digite o seu email" class="form-control" autofocus required>
                                @if($errors->has('email'))
                                    <span class="text-danger">
                                        {{ $errors->first('email') }}
                                    </span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" name="password" placeholder="Digite a sua senha" class="form-control" autofocus required>
                                @if($errors->has('password'))
                                    <span class="text-danger">
                                        {{ $errors->first('password') }}
                                    </span>
                                @endif
                            </div>
                            <div class="d-grid mx-auto">
                                <button type="submit" class="btn btn-dark btn-block">LOGIN</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </row>
    </container>
</main>

@endsection