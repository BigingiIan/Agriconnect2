<!-- resources/views/partials/buyer-sidebar.blade.php -->
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('buyer.dashboard') }}">
            Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.market') }}">
            Marketplace
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('buyer.orders') }}">
            My Orders
        </a>
    </li>
</ul>