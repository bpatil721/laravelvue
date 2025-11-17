import './bootstrap';
import { createApp } from 'vue';

// Import all Vue components
import BladeCarousel from './components/BladeCarousel.vue';
import ProductTab from './components/ProductTab.vue';
import ChildProduct from './components/ChildProduct.vue';
import ProductImage from './components/ProductImage.vue';
import BestProduct from './components/BestProduct.vue';
import SingleProduct from './components/SingleProduct.vue';
import CommonFilter from './components/CommonFilter.vue';
import AddToCart from './components/AddToCart.vue';
import ProductList from './components/ProductList.vue';
import ProductVue from './components/ProductVue.vue';
import CategoryList from './components/CategoryList.vue';


// ======================================================
// Create ONE Vue app instance (recommended clean setup)
// ======================================================

const app = createApp({
    data() {
        return {
            // Initial product data from Laravel Blade
            products: window.initialProducts || [],
        };
    },

    methods: {
        // Handle category change if needed
        onCategoryChanged(newCategory) {
            // Optional redirect to filter by category
            window.location.href = `/shop?category=${newCategory}`;
        },

        // Update product list dynamically when CommonFilter emits event
        updateProducts(newProducts) {
            console.log('------------set---------', newProducts);
            // Expecting structure: { product: [...], category: [...] }
            this.products = newProducts.product;
        }
    }
});


// ======================================================
// Register Global Components
// ======================================================
app.component('blade-carousel', BladeCarousel);
app.component('producttab', ProductTab);
app.component('childproduct', ChildProduct);
app.component('productimage', ProductImage);
app.component('bestproduct', BestProduct);
app.component('singleproduct', SingleProduct);
app.component('commonfilter', CommonFilter);
app.component('add-to-cart', AddToCart);
app.component('productlist', ProductList);
app.component('productvue', ProductVue);
app.component('categorylist', CategoryList);


// ======================================================
// Mount Vue app to your main layout root (e.g. #app)
// Make sure shop.blade.php is wrapped inside <div id="app">
// ======================================================
const appElement = document.getElementById('app');
if (appElement) {
    app.mount('#app');
}
