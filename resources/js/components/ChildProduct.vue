<template>
    <div :class="compact ? 'col-lg-4' : 'col-md-6 col-lg-4 col-xl-3'">
        <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
            <div class="product-item-inner border rounded">
                <div class="product-item-inner-item">
                    <img :src="products.image || '/assets/img/product-3.png'" class="img-fluid w-100 rounded-top" alt="">
                    <div class="products-new">New</div>
                    <div class="products-details">
                        <a :href="`/product-detail/${products.id}`">
    <i class="fa fa-eye fa-1x"></i>
</a>
                    </div>
                </div>
                <div class="text-center rounded-bottom p-4">
                    <a href="#" class="d-block mb-2">{{ products.category?.name || 'Category' }}</a>
                    <a href="#" class="d-block h4">{{ products.title }} <br> G2356</a>
                    <del class="me-2 fs-5">{{ products.price?.regular_price }}</del>
                    <span class="text-primary fs-5">{{ products.price?.sale_price }}</span>
                </div>
            </div>
            <div
                class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                <add-to-cart :products="products" :isLoading="isLoading" :inCart="inCart" :cart-item="cartItem" :loading-product-id="loadingProductId" @add-to-cart="$emit('add-to-cart', products)" ></add-to-cart>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex">
                        <i class="fas fa-star text-primary"></i>
                        <i class="fas fa-star text-primary"></i>
                        <i class="fas fa-star text-primary"></i>
                        <i class="fas fa-star text-primary"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="d-flex">
                        <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span></a>
                        <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    export default{
        name :'ChildProduct',
        props:{
            products:{
                type: Object,
                required: true
            },
            cartItem: {
                type: Array,
                default: () => []
            },
            compact: {
            type: Boolean,
            default: false
            },

            loadingProductId: Number
        },
        data(){
            return {
                isAdded : false
                
            }
        },
        emits: ['add-to-cart'],
        computed:{
            inCart(){
                return this.cartItem.includes(this.products.id)
            },
            isLoading() {
                return this.loadingProductId === this.products.id;
            },
            isDisabled(){
                return this.inCart || this.loadingProductId == this.products.id
            }

        },
        mounted(){
            
        }

    }
</script>