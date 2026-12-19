@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p>Welcome {{\Auth::guard('web')->user()->email}}</p>
                    <p>You are logged in!</p>
                    <?php         
                        $base = \URL::to('/');
                        $base = implode(array_slice(explode('/', preg_replace('/https?:\/\/(www\.)?/', '', $base)), 0, 1));
                        //$url = 'http://admin.' . $base;
                        $url = env('WEB_UI_URL');
                    ?>
                    <a href="{{$url}}">Click here to login into the web system</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
