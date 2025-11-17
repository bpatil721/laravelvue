<template>
      <div v-for="product in allProducts" class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div  class="products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img :src="product.image || '/assets/img/products-3.png'" class="img-fluid w-100 h-100" alt="Image">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                    <a  :href="`/product-detail/${product.id}`"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="#" class="d-block mb-2">{{ product.category.title }}</a>
                                    <a href="#" class="d-block h4">{{ product.title }} <br> G2356</a>
                                    <del class="me-2 fs-5">{{ product.price.sale_price }}</del>
                                    <span class="text-primary fs-5">{{ product.price.original_price }}</span>
                                </div>
                            </div>
                        </div>                  
                    </div>
                </div>
</template>
<script>
export default{ 
    props:{
        allProducts:{
           type : Array,
           default : () => []
        }
    }
}
</script>