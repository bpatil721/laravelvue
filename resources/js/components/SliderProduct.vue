<template  class="slider-product">
    <div ref="carousel" class="productList-carousel owl-carousel pt-4 wow fadeInUp" data-wow-delay="0.3s">
        <div class="row g-0">
            <div class="col-5">
                <div class="products-mini-img border-end h-100">
                    <ProductImage :src="product.image" alt="Product Image">
                    <div class="products-mini-icon rounded-circle bg-primary">
                        <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                    </div>
                      </ProductImage>
                </div>    
            </div>
        </div>
    </div>
</template>
<script>
  import { nextTick } from 'vue'
    export default{
        name :'SliderProduct',
        props:{
            allProducts:{
                type: Object,
                required: true
            }
        },   mounted() {
      this.initializeCarousel();
    },
    methods: {
      initializeCarousel() {
        nextTick(() => {
          const jq = window.jQuery || window.$;
          if (jq && jq.fn && typeof jq.fn.owlCarousel === 'function') {
            jq(this.$refs.carousel).owlCarousel({
              items: 3,
              loop: true,
              autoplay: true,
              nav: true,
              dots: true
            });
          }
        });
      }
    }
        
    }
</script>