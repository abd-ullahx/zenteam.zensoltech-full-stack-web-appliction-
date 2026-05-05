@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Too Many Requests</div>
                
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h4 class="alert-heading">Rate Limit Exceeded</h4>
                        <p>You have made too many requests. Please wait a moment and try again.</p>
                        <hr>
                        <p class="mb-0">For security reasons, we limit the number of login attempts. Please try again in a few minutes.</p>
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="btn btn-primary">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
