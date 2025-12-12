<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentFilters = {};
    
    // Category filter
    document.querySelectorAll('.category-filter').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                currentFilters.category_id = this.value;
                filterProducts(currentFilters);
            }
        });
    });
    
    // Brand filter
    document.querySelectorAll('.brand-filter').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                currentFilters.brand_id = this.value;
                filterProducts(currentFilters);
            }
        });
    });
    
    // Attribute filter
    document.querySelectorAll('.attribute-filter').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                currentFilters.attribute_name = this.getAttribute('data-attribute-name');
                currentFilters.attribute_value = this.getAttribute('data-attribute-value');
                filterProducts(currentFilters);
            }
        });
    });
    
    // Sort filter
    document.getElementById('sort-products').addEventListener('change', function() {
        currentFilters.sort = this.value;
        filterProducts(currentFilters);
    });
    
    // Reset filter
    document.getElementById('reset-filters-btn').addEventListener('click', function() {
        // Uncheck all radio buttons
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.checked = false;
        });
        
        // Reset sort to default
        document.getElementById('sort-products').value = 'newest';
        
        // Clear current filters
        currentFilters = {};
        filterProducts({});
    });
    
    function filterProducts(filters) {
        // Show loading state
        document.getElementById('products-container').innerHTML = 
            '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading products...</p></div>';
        
        // Update URL without page reload
        updateUrlParams(filters);
        
        // AJAX request
        fetch('{{ route("shop.filter") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(filters)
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
                document.getElementById('product-count').textContent = data.total;
                
                // Update active states
                updateActiveFilterStates(filters);
            } else {
                throw new Error('Server returned error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('products-container').innerHTML = 
                '<div class="alert alert-danger">Error loading products. Please try again.</div>';
        });
    }
    
    function updateActiveFilterStates(filters) {
        // Remove active class from all filter buttons
        document.querySelectorAll('.category-filter, .brand-filter, .attribute-filter')
            .forEach(btn => btn.parentElement.classList.remove('active'));
        
        // Add active class to current filter
        if (filters.category_id) {
            const activeCategory = document.querySelector(`.category-filter[value="${filters.category_id}"]`);
            if (activeCategory) activeCategory.parentElement.classList.add('active');
        }
        if (filters.brand_id) {
            const activeBrand = document.querySelector(`.brand-filter[value="${filters.brand_id}"]`);
            if (activeBrand) activeBrand.parentElement.classList.add('active');
        }
        if (filters.attribute_name && filters.attribute_value) {
            const activeAttribute = document.querySelector(`.attribute-filter[data-attribute-name="${filters.attribute_name}"][data-attribute-value="${filters.attribute_value}"]`);
            if (activeAttribute) activeAttribute.parentElement.classList.add('active');
        }
    }
    
    function updateUrlParams(filters) {
        const url = new URL(window.location);
        
        // Remove existing filter params
        ['category_id', 'brand_id', 'attribute_name', 'attribute_value', 'sort'].forEach(param => {
            url.searchParams.delete(param);
        });
        
        // Add new filter params
        Object.keys(filters).forEach(key => {
            if (filters[key]) {
                url.searchParams.set(key, filters[key]);
            }
        });
        
        // Update URL without reloading
        window.history.pushState({}, '', url);
    }
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const filters = {};
        
        if (urlParams.has('category_id')) filters.category_id = urlParams.get('category_id');
        if (urlParams.has('brand_id')) filters.brand_id = urlParams.get('brand_id');
        if (urlParams.has('attribute_name')) filters.attribute_name = urlParams.get('attribute_name');
        if (urlParams.has('attribute_value')) filters.attribute_value = urlParams.get('attribute_value');
        if (urlParams.has('sort')) filters.sort = urlParams.get('sort');
        
        // Update UI to match URL state
        updateUIFromFilters(filters);
        filterProducts(filters);
    });
    
    function updateUIFromFilters(filters) {
        // Reset all selections
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.checked = false;
        });
        document.getElementById('sort-products').value = 'newest';
        
        // Set selections based on filters
        if (filters.category_id) {
            const categoryRadio = document.querySelector(`.category-filter[value="${filters.category_id}"]`);
            if (categoryRadio) categoryRadio.checked = true;
        }
        if (filters.brand_id) {
            const brandRadio = document.querySelector(`.brand-filter[value="${filters.brand_id}"]`);
            if (brandRadio) brandRadio.checked = true;
        }
        if (filters.attribute_name && filters.attribute_value) {
            const attributeRadio = document.querySelector(`.attribute-filter[data-attribute-name="${filters.attribute_name}"][data-attribute-value="${filters.attribute_value}"]`);
            if (attributeRadio) attributeRadio.checked = true;
        }
        if (filters.sort) {
            document.getElementById('sort-products').value = filters.sort;
        }
    }
    
    // Initialize filters from URL on page load
    const urlParams = new URLSearchParams(window.location.search);
    const initialFilters = {};
    
    if (urlParams.has('category_id')) initialFilters.category_id = urlParams.get('category_id');
    if (urlParams.has('brand_id')) initialFilters.brand_id = urlParams.get('brand_id');
    if (urlParams.has('attribute_name')) initialFilters.attribute_name = urlParams.get('attribute_name');
    if (urlParams.has('attribute_value')) initialFilters.attribute_value = urlParams.get('attribute_value');
    if (urlParams.has('sort')) initialFilters.sort = urlParams.get('sort');
    
    if (Object.keys(initialFilters).length > 0) {
        updateUIFromFilters(initialFilters);
        currentFilters = initialFilters;
    }
});
</script>