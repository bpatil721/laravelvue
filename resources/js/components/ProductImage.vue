<template>
    <div class="product-image-wrapper position-relative">
      <img
        :src="imageSrc"
        :alt="alt"
        class="img-fluid w-100 h-100 rounded"
        @error="onError"
      />
      <slot></slot> <!-- Optional: for overlay icons or badges -->
    </div>
  </template>
  
  <script>
  export default {
    name: 'ProductImage',
    props: {
      src: {
        type: String,
        default: ''
      },
      alt: {
        type: String,
        default: 'Product image'
      },
      fallback: {
        type: String,
        default: '/assets/img/product-3.png'
      }
    },
    computed: {
      imageSrc() {
        return this.src && this.src.trim() !== ''
          ? this.src
          : this.fallback;
      }
    },
    methods: {
      onError(e) {
        e.target.src = this.fallback;
      }
    }
  }
  </script>
  
  <style scoped>
  .product-image-wrapper img {
    object-fit: cover;
  }
  </style>
  