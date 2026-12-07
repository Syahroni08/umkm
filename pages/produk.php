<section id="view-produk" class="page-view">
            <div class="product-toolbar">
                <input type="search" id="productSearchInput" class="search-input" placeholder="Cari nama produk..." oninput="renderProducts()">
                <button type="button" class="btn-primary-md" onclick="openProductModal()">+ Produk</button>
            </div>

            <div class="product-cards-stack" id="productsListContainer"></div>
        </section>
