<!-- resources/views/buyer/market.blade.php -->
@extends('layouts.app')

@section('title', 'Marketplace')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Marketplace</h1>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-filter"></i> Filter
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="?category=vegetables">Vegetables</a></li>
            <li><a class="dropdown-item" href="?category=fruits">Fruits</a></li>
            <li><a class="dropdown-item" href="?category=grains">Grains</a></li>
            <li><a class="dropdown-item" href="?category=dairy">Dairy</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('buyer.market') }}">Show All</a></li>
        </ul>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" placeholder="Search products..." id="searchInput">
                    </div>
                    <div class="col-md-4">
                        <select class="form-control" id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="vegetables">Vegetables</option>
                            <option value="fruits">Fruits</option>
                            <option value="grains">Grains & Cereals</option>
                            <option value="dairy">Dairy Products</option>
                            <option value="poultry">Poultry</option>
                            <option value="livestock">Livestock</option>
                            <option value="herbs">Herbs & Spices</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row" id="productsContainer">
    @forelse($products as $product)
    <div class="col-md-6 col-lg-4 mb-4 product-item" 
         data-product-id="{{ $product->id }}"     
    data-name="{{ strtolower($product->name) }}" 
         data-category="{{ $product->category }}"
         data-price="{{ $product->price }}">
        <div class="card h-100 market-product-card">
            <!-- Product Image with Quick Actions -->
            <div class="product-image-section">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="card-img-top product-image" 
                         alt="{{ $product->name }}"
                         onclick="openProductModal({{ $product->id }})">
                @else
                    <div class="card-img-top product-image-placeholder d-flex align-items-center justify-content-center">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                @endif
                
                <!-- Quick Action Overlay -->
                <div class="product-actions-overlay">
                    <button class="btn btn-light btn-sm rounded-circle me-2" 
                            onclick="openProductModal({{ $product->id }})"
                            data-bs-toggle="tooltip" title="Quick View">
                        <i class="fas fa-eye"></i>
                    </button>
                    @if($product->is_available)
                        <button class="btn btn-success btn-sm rounded-circle"
                                data-bs-toggle="tooltip" title="Add to Cart"
                                onclick="addToCart({{ $product->id }})">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    @endif
                </div>

                <!-- Status Badges -->
                <div class="product-badges">
                    @if(!$product->is_available)
                        <span class="badge bg-danger">Out of Stock</span>
                    @elseif($product->quantity < 10)
                        <span class="badge bg-warning">Low Stock</span>
                    @endif
                    
                    @if($product->accepts_bids)
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-gavel"></i> Bids Welcome
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <h6 class="card-title">{{ $product->name }}</h6>
                <p class="card-text text-muted small mb-2">
                    {{ Str::limit($product->description, 80) }}
                </p>
                
                <div class="product-meta mb-2">
                    <small class="text-muted">
                        <i class="fas fa-user"></i> {{ $product->farmer->name }}
                    </small>
                    <small class="text-muted ms-2">
                        <i class="fas fa-tag"></i> {{ ucfirst($product->category) }}
                    </small>
                </div>

                <div class="product-pricing">
                    <div class="price-section">
                        <span class="h5 text-success mb-0">Ksh {{ number_format($product->price, 2) }}</span>
                        <small class="text-muted d-block">per unit</small>
                    </div>
                    
                    <div class="stock-section">
                        <small class="{{ $product->quantity > 10 ? 'text-success' : 'text-warning' }}">
                            <i class="fas fa-box"></i> {{ $product->quantity }} available
                        </small>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-transparent">
                <div class="action-buttons">
                    @if($product->accepts_bids)
                    <button class="btn btn-warning btn-sm me-2" 
                            data-bs-toggle="modal" 
                            data-bs-target="#bidModal{{ $product->id }}">
                        <i class="fas fa-gavel"></i> Bid
                    </button>
                    @endif
                    
                    @if($product->is_available && $product->quantity > 0)
                    <button class="btn btn-success btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#purchaseModal{{ $product->id }}">
                        <i class="fas fa-shopping-cart"></i> Buy
                    </button>
                    @else
                    <button class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-times"></i> Out of Stock
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bid Modal -->
        <div class="modal fade" id="bidModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('buyer.place-bid', $product) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Place Bid - {{ $product->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if($product->image)
                                <div class="text-center mb-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 150px;">
                                </div>
                            @endif
                            <div class="alert alert-info">
                                <small>
                                    <i class="fas fa-info-circle"></i> 
                                    The farmer will review your bid and may accept or reject it.
                                </small>
                            </div>
                            <p><strong>Current Price:</strong> Ksh {{ number_format($product->price, 2) }}</p>
                            <div class="mb-3">
                                <label for="amount{{ $product->id }}" class="form-label">Your Bid Amount (Ksh)</label>
                                <input type="number" class="form-control" id="amount{{ $product->id }}" 
                                       name="amount" step="0.01" min="0.01" 
                                       value="{{ $product->price }}" required>
                                <div class="form-text">Enter your proposed price for this product</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-paper-plane"></i> Submit Bid
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Purchase Modal -->
        <div class="modal fade" id="purchaseModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('buyer.purchase', $product) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Purchase - {{ $product->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if($product->image)
                                <div class="text-center mb-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 150px;">
                                </div>
                            @endif
                            <p><strong>Price:</strong> Ksh {{ number_format($product->price, 2) }} per unit</p>
                            <p><strong>Available:</strong> {{ $product->quantity }} units</p>
                            
                            <div class="mb-3">
                                <label for="quantity{{ $product->id }}" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="quantity{{ $product->id }}" 
                                       name="quantity" min="1" max="{{ $product->quantity }}" 
                                       value="1" required>
                            </div>
                            
                            <div class="alert alert-warning">
                                <small>
                                    <i class="fas fa-truck"></i> 
                                    Delivery cost will be calculated based on your location
                                </small>
                            </div>
                            
                            <p class="total-price fw-bold">
                                Subtotal: Ksh <span id="totalPrice{{ $product->id }}">{{ number_format($product->price, 2) }}</span>
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-search fa-3x mb-3"></i>
            <h4>No Products Available</h4>
            <p class="mb-0">There are no products available in the marketplace at the moment.</p>
            <p>Please check back later or contact farmers directly.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Product Quick View Modal -->
<div class="modal fade" id="productQuickView" tabindex="-1" aria-labelledby="quickViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickViewTitle">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="quickViewContent">
                <!-- Content will be loaded via JavaScript -->
                <div class="text-center py-4">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading product details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <a href="#" class="btn btn-outline-success" id="fullDetailsBtn">
                    <i class="fas fa-external-link-alt"></i> View Full Details
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .market-product-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .market-product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    
    .product-image-section {
        position: relative;
        overflow: hidden;
        border-radius: 8px 8px 0 0;
    }
    
    .product-image {
        height: 200px;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .product-image:hover {
        transform: scale(1.05);
    }
    
    .product-image-placeholder {
        height: 200px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .product-actions-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .market-product-card:hover .product-actions-overlay {
        opacity: 1;
    }
    
    .product-badges {
        position: absolute;
        top: 10px;
        left: 10px;
    }
    
    .product-pricing {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
    }
    
    .price-section {
        flex: 1;
    }
    
    .stock-section {
        text-align: right;
    }
    
    .action-buttons {
        display: flex;
        justify-content: space-between;
    }
    
    .action-buttons .btn {
        flex: 1;
        margin: 0 2px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Calculate total price for purchase modals
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($products as $product)
        const quantityInput{{ $product->id }} = document.getElementById('quantity{{ $product->id }}');
        const totalPrice{{ $product->id }} = document.getElementById('totalPrice{{ $product->id }}');
        
        if (quantityInput{{ $product->id }} && totalPrice{{ $product->id }}) {
            quantityInput{{ $product->id }}.addEventListener('input', function() {
                const quantity = parseInt(this.value) || 0;
                const price = {{ $product->price }};
                const subtotal = quantity * price;
                totalPrice{{ $product->id }}.textContent = subtotal.toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            });
        }
        @endforeach

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Search and filter functionality
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const productItems = document.querySelectorAll('.product-item');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const category = categoryFilter.value;

            productItems.forEach(item => {
                const name = item.dataset.name;
                const itemCategory = item.dataset.category;
                const matchesSearch = name.includes(searchTerm);
                const matchesCategory = !category || itemCategory === category;

                if (matchesSearch && matchesCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);
    });

// Quick View Functionality
function openQuickView(productId) {
    // Show loading state
    const quickViewContent = document.getElementById('quickViewContent');
    quickViewContent.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading product details...</p>
        </div>
    `;
    
    // Show the modal
    const quickViewModal = new bootstrap.Modal(document.getElementById('productQuickView'));
    quickViewModal.show();
    
    // Fetch product details via AJAX
    fetch(`/buyer/products/${productId}/quick-view`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update modal title
            document.getElementById('quickViewTitle').textContent = data.product.name;
            
            // Update modal content
            quickViewContent.innerHTML = data.html;
        } else {
            quickViewContent.innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Failed to load product details. Please try again.</p>
                    <button class="btn btn-sm btn-outline-danger" onclick="openQuickView(${productId})">
                        Retry
                    </button>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        quickViewContent.innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Network error. Please check your connection and try again.</p>
                <button class="btn btn-sm btn-outline-danger" onclick="openQuickView(${productId})">
                    Retry
                </button>
            </div>
        `;
    });
}

function closeQuickView() {
    const quickViewModal = bootstrap.Modal.getInstance(document.getElementById('productQuickView'));
    quickViewModal.hide();
}

// Update the product image click handler and quick view button
document.addEventListener('DOMContentLoaded', function() {
    // Update all product image clicks to use quick view
    document.querySelectorAll('.product-image').forEach(img => {
        img.style.cursor = 'pointer';
        img.addEventListener('click', function() {
            const productId = this.closest('.product-item').dataset.productId;
            openQuickView(productId);
        });
    });
    
    // Update all quick view buttons
    document.querySelectorAll('[onclick*="openProductModal"]').forEach(btn => {
        const oldOnClick = btn.getAttribute('onclick');
        const productId = oldOnClick.match(/openProductModal\((\d+)\)/)[1];
        btn.setAttribute('onclick', `openQuickView(${productId})`);
    });
});

function addToCart(productId) {
    const quantity = 1; // Default quantity
    
    fetch(`/buyer/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            const toast = document.createElement('div');
            toast.className = 'alert alert-success alert-dismissible fade show position-fixed';
            toast.style.top = '20px';
            toast.style.right = '20px';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <i class="fas fa-check-circle"></i> ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(toast);
            
            // Update cart count in navbar (if you add it)
            updateCartCount(data.cart_count);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        } else {
            alert(data.error || 'Failed to add product to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add product to cart');
    });
}

function updateCartCount(count) {
    // Update cart count in navbar if you have a cart indicator
    const cartCountElement = document.getElementById('cartCount');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}
</script>
@endpush