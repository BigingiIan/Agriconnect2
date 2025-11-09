@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Driver Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button class="btn btn-outline-success" onclick="updateDriverLocation()">
            <i class="fas fa-sync-alt"></i> Update My Location
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Assigned Deliveries</h5>
                <h2 class="card-text">{{ $assignedDeliveries }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Completed</h5>
                <h2 class="card-text">{{ $completedDeliveries }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">In Progress</h5>
                <h2 class="card-text">{{ $inProgressDeliveries }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Earnings</h5>
                <h2 class="card-text">Ksh {{ number_format($totalEarnings, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Current Deliveries -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Current Deliveries</h5>
            </div>
            <div class="card-body">
                @if($currentDeliveries->count() > 0)
                    <div class="list-group">
                        @foreach($currentDeliveries as $order)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Order #{{ $order->id }}</h6>
                                <span class="badge bg-primary">{{ ucfirst($order->status) }}</span>
                            </div>
                            <p class="mb-1"><strong>Product:</strong> {{ $order->product->name }}</p>
                            <p class="mb-1"><strong>Buyer:</strong> {{ $order->buyer->name }}</p>
                            <p class="mb-1"><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                            <p class="mb-1"><strong>Amount:</strong> Ksh {{ number_format($order->amount, 2) }}</p>
                            <small class="text-muted">Assigned: {{ $order->updated_at->diffForHumans() }}</small>
                            
                            <div class="mt-2">
                                <form action="{{ route('driver.deliveries.update-status', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @if($order->status === 'paid')
                                        <input type="hidden" name="status" value="shipped">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-shipping-fast"></i> Start Delivery
                                        </button>
                                    @elseif($order->status === 'shipped')
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Mark as Delivered
                                        </button>
                                    @endif
                                </form>
                                
                                <a href="{{ route('driver.deliveries.show', $order) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Current Deliveries</h5>
                        <p class="text-muted">You don't have any assigned deliveries at the moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delivery History -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Deliveries</h5>
            </div>
            <div class="card-body">
                @if($recentDeliveries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Status</th>
                                    <th>Earnings</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentDeliveries as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ Str::limit($order->product->name, 20) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : 'primary' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>Ksh {{ number_format($order->delivery_cost, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Delivery History</h5>
                        <p class="text-muted">Your delivery history will appear here.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Location Status -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">My Location Status</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Availability</h6>
                        <span class="badge bg-{{ Auth::user()->is_available ? 'success' : 'danger' }}">
                            {{ Auth::user()->is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                    <form action="{{ route('driver.toggle-availability') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-{{ Auth::user()->is_available ? 'warning' : 'success' }} btn-sm">
                            {{ Auth::user()->is_available ? 'Go Offline' : 'Go Online' }}
                        </button>
                    </form>
                </div>
                
                @if($driverLocation)
                <div class="mt-3">
                    <h6>Last Known Location</h6>
                    <p class="mb-1">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        Lat: {{ $driverLocation->latitude }}, Lng: {{ $driverLocation->longitude }}
                    </p>
                    <small class="text-muted">
                        Updated: {{ $driverLocation->location_updated_at->diffForHumans() }}
                    </small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateDriverLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                fetch('{{ route("driver.location.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        latitude: lat,
                        longitude: lng
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Location updated successfully!');
                        location.reload();
                    } else {
                        alert('Failed to update location: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to update location. Please try again.');
                });
            },
            function(error) {
                alert('Unable to get your location. Please ensure location services are enabled.');
            }
        );
    } else {
        alert('Geolocation is not supported by your browser.');
    }
}
</script>
@endpush