<!-- resources/views/partials/buyer-sidebar.blade.php -->
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('buyer.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.market') }}">
            <i class="fas fa-store"></i> Marketplace
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.cart') }}">
            <i class="fas fa-shopping-cart"></i> Shopping Cart
            @php
                $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
            @endphp
            @if($cartCount > 0)
                <span class="badge bg-success float-end">{{ $cartCount }}</span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.orders') }}">
            <i class="fas fa-list-alt"></i> My Orders
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.bids') }}">
            <i class="fas fa-gavel"></i> My Bids
        </a>
    </li>
</ul>