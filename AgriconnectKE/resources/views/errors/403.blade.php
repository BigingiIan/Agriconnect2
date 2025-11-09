@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">Access Denied (403)</div>

                <div class="card-body">
                    <h4>{{ $message ?? 'Unauthorized Access' }}</h4>
                    
                    @if(isset($required_role) && isset($current_role))
                    <p>Required role: <strong>{{ ucfirst($required_role) }}</strong></p>
                    <p>Your role: <strong>{{ ucfirst($current_role) }}</strong></p>
                    @endif

                    <hr>
                    
                    <div class="mt-3">
                        @auth
                            @if($current_role === 'farmer')
                                <a href="{{ route('farmer.dashboard') }}" class="btn btn-primary">Go to Farmer Dashboard</a>
                            @elseif($current_role === 'buyer')
                                <a href="{{ route('buyer.dashboard') }}" class="btn btn-primary">Go to Buyer Dashboard</a>
                            @elseif($current_role === 'driver')
                                <a href="{{ route('driver.dashboard') }}" class="btn btn-primary">Go to Driver Dashboard</a>
                            @elseif($current_role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Go to Admin Dashboard</a>
                            @endif
                        @endauth
                        <a href="{{ route('home') }}" class="btn btn-secondary">Return to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection