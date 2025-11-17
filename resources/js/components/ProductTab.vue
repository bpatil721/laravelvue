<template>
    <div class="row g-4">
        <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
            <h1>Our Products</h1>
        </div>
        <div class="col-lg-8 text-end wow fadeInRight" data-wow-delay="0.1s">
            <ul class="nav nav-pills d-inline-flex text-center mb-5">
                <li class="nav-item mb-4">
                    <a class="d-flex mx-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill"
                        href="#tab-1">
                        <span class="text-dark" style="width: 130px;">All Products</span>
                    </a>
                </li>
                <li class="nav-item mb-4">
                    <a class="d-flex py-2 mx-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-2">
                        <span class="text-dark" style="width: 130px;">New Arrivals</span>
                    </a>
                </li>
                <li class="nav-item mb-4">
                    <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-3">
                        <span class="text-dark" style="width: 130px;">Featured</span>
                    </a>
                </li>
                <li class="nav-item mb-4">
                    <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-4">
                        <span class="text-dark" style="width: 130px;">Top Selling</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="tab-content">
        <div id="tab-1" class="tab-pane fade show p-0 active">
            <div class="row g-4">
                <childproduct v-for="products in allProducts" :products="products" :cart-item="cartItem" :disabled-product-id="loadingProductId" @add-to-cart="saveToCart"></childproduct>                
            </div>
        </div>  
        <div id="tab-2" class="tab-pane fade show p-0">
            <div class="row g-4">
                <childproduct v-for="products in newProducts"  :products="products" @add-to-cart="saveToCart"></childproduct>                
            </div>
        </div>
        <div id="tab-3" class="tab-pane fade show p-0">
            <div class="row g-4">
                <childproduct v-for="products in featuredProducts"   :products="products" @add-to-cart="saveToCart"></childproduct>                
            </div>
        </div>   
        <div id="tab-4" class="tab-pane fade show p-0">
            <div class="row g-4">
                <childproduct v-for="products in topSellingProduct" :products="products"   @add-to-cart="saveToCart"></childproduct>                
            </div>
        </div>
                     
    </div>
</template>
<script>
import axios from 'axios';

export default{
    name: 'ProductTab',
    props:{
        allProducts:{
            type: Array,
            default:() =>[]
        },        
        newProducts:{
            type: Array,
            default:() =>[]
        },
        topSellingProduct:{
            type: Array,
            default:() =>[]
        },
        featuredProducts:{
            type: Array,
            default:() =>[]
        },
    },
    data(){
        return {
            cartItem : [],
            loadingProductId : null
        }
    },  
    methods:{
        saveToCart(product){
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            const index = cart.findIndex(p => p.id === product.id);
           
            if(index > -1){
                cart[index].quantity += 1;                
            }else{
                cart.push({...product, quantity: 1 })
            }
            localStorage.setItem("cart",JSON.stringify(cart));
            this.loadingProductId  = product.id;
            console.log('call----------------',product);
            axios.post('carts',{ 'product_id': product.id})
            .then(res =>{
                console.log('Added to cart:', res.data);
                if(!this.cartItem.includes(product.id)){
                    this.cartItem.push(product.id)
                }
            }) .catch(error => {
                this.loadingProductId = null;
                console.error(error);
            });
        }
    },
    mounted(){
        axios.get('carts-items')
            .then(res => {
          

                const items = res.data.data ?? res.data; // check if data wrapped
                console.log('items ==>',items);
                this.cartItem = items.map(item => item.product_id);
                console.log('cartItem IDs =>', this.cartItem);

            })
            .catch(error => {
                console.error('Cart fetch error:', error);
            }).finally(() => {
                this.loadingProductId = null; // stop spinner
            });
        }
}
</script>