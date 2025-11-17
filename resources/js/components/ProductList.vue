<template>
    <div ref="carousel" class="productList-carousel owl-carousel pt-4 wow fadeInUp" data-wow-delay="0.3s">
      <div v-for="product in allProducts" :key="product.id" class="productImg-carousel productList-item">
        <div class="productImg-item products-mini-item border">
          <div class="row g-0">
            <div class="col-5">
              <div class="products-mini-img border-end h-100">
                  <productimage :src="product.image" alt="Product Image">
                      <div class="products-mini-icon rounded-circle bg-primary">
                          <a :href="`/product-detail/${product.id}`"><i class="fa fa-eye fa-1x text-white"></i></a>
                      </div>
                  </productimage>
              </div>
            </div>
            <div class="col-7">
              <div class="products-mini-content p-3">
                <a href="#" class="d-block mb-2">{{ product.title }}</a>
                <a href="#" class="d-block h4">Apple iPad Mini <br> G2356</a>
                <del class="me-2 fs-5">$1,250.00</del>
                <span class="text-primary fs-5">$1,050.00</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  import { nextTick } from 'vue'
  
  export default {
    name: 'ProductList',
    
    props: {
      allProducts: {
        type: Array,
        default: () => []
      }
    },
    mounted() {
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
  