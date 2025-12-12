<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentFilters = {};
    
    // Category filter
    document.querySelectorAll('.category-filter').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.category-filter').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const categoryId = this.getAttribute('data-category-id');
            currentFilters.category_id = categoryId || '';
            applyFilters();
        });
    });
    
    // Brand filter
    document.querySelectorAll('.brand-filter').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.brand-filter').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const brandId = this.getAttribute('data-brand-id');
            currentFilters.brand_id = brandId || '';
            applyFilters();
        });
    });
    
    // Attribute filter
    document.querySelectorAll('.attribute-filter').forEach(button => {
        button.addEventListener('click', function() {
            this.classList.toggle('active');
            
            const attributeName = this.getAttribute('data-attribute-name');
            const attributeValue = this.getAttribute('data-attribute-value');
            
            if (this.classList.contains('active')) {
                currentFilters.attribute_name = attributeName;
                currentFilters.attribute_value = attributeValue;
            } else {
                delete currentFilters.attribute_name;
                delete currentFilters.attribute_value;
            }
            applyFilters();
        });
    });
    
    // Price filter
    document.getElementById('apply-price').addEventListener('click', function() {
        const minPrice = document.getElementById('min-price').value;
        const maxPrice = document.getElementById('max-price').value;
        
        if (minPrice) currentFilters.min_price = minPrice;
        else delete currentFilters.min_price;
        
        if (maxPrice) currentFilters.max_price = maxPrice;
        else delete currentFilters.max_price;
        
        applyFilters();
    });
    
    // Sort products
    document.getElementById('sort-products').addEventListener('change', function() {
        currentFilters.sort = this.value;
        applyFilters();
    });
    
    // Clear all filters
    document.getElementById('clear-filters').addEventListener('click', function() {
        resetFilters();
    });
    
    // Reset filters from empty state
    document.getElementById('reset-filters')?.addEventListener('click', function() {
        resetFilters();
    });
    
    function applyFilters() {
        // Show loading state
        showLoadingState();
        
        // AJAX request
        fetch('{{ route("shop.filter") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(currentFilters)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('products-container').innerHTML = data.products_html;
                document.getElementById('pagination-container').innerHTML = data.pagination;
                updateProductsCount(data.total);
            } else {
                throw new Error('Server returned error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorState();
        });
    }
    
    function resetFilters() {
        // Reset all filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.category-filter, .brand-filter').forEach(btn => {
            if (btn.getAttribute('data-category-id') === '' || btn.getAttribute('data-brand-id') === '') {
                btn.classList.add('active');
            }
        });
        
        // Reset price inputs
        document.getElementById('min-price').value = '';
        document.getElementById('max-price').value = '';
        document.getElementById('sort-products').value = 'newest';
        
        // Clear current filters
        currentFilters = {};
        
        applyFilters();
    }
    
    function showLoadingState() {
        document.getElementById('products-container').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading products...</p>
            </div>
        `;
    }
    
    function showErrorState() {
        document.getElementById('products-container').innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <h5>Error loading products</h5>
                <p>Please try again later</p>
                <button class="btn btn-primary" onclick="window.location.reload()">
                    Reload Page
                </button>
            </div>
        `;
    }
    
    function updateProductsCount(total) {
        const countElement = document.getElementById('products-count');
        if (countElement) {
            countElement.textContent = `Showing ${total} products`;
        }
    }
});
</script>