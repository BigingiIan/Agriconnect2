@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Product Bids</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        @if($bids->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Buyer</th>
                            <th>Buyer Phone</th>
                            <th>Bid Amount</th>
                            <th>Product Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bids as $bid)
                        <tr>
                            <td>
                                <strong>{{ $bid->product->name }}</strong>
                            </td>
                            <td>{{ $bid->buyer->name }}</td>
                            <td>{{ $bid->buyer->phone }}</td>
                            <td>Ksh {{ number_format($bid->amount, 2) }}</td>
                            <td>Ksh {{ number_format($bid->product->price, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $bid->status == 'pending' ? 'warning' : ($bid->status == 'accepted' ? 'success' : 'danger') }}">
                                    {{ ucfirst($bid->status) }}
                                </span>
                            </td>
                            <td>{{ $bid->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                @if($bid->status == 'pending')
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('farmer.bids.accept', $bid) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" 
                                                onclick="return confirm('Accept this bid of Ksh {{ number_format($bid->amount, 2) }}?')">
                                            Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('farmer.bids.reject', $bid) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Reject this bid?')">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-muted">Action taken</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bids->links() }}
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-gavel fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Bids Received</h4>
                    <p class="text-muted">When buyers place bids on your products, they will appear here.</p>
                    <p class="text-muted">Make sure your products have "Accept Bids" enabled!</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection