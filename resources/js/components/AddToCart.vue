<template>
    <a href="javascript:void(0)" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4" :class="{ 'disabled' : inCart }"  @click.prevent="$emit('add-to-cart', products)"><i class="fas fa-shopping-cart me-2"></i> <span v-if="inCart"> Added</span> 
    <span v-else-if="isLoading">
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Adding...
    </span>
    <span v-else>Add To Cart</span> </a>
</template>

<script>
export default {
    name: 'AddToCart',
    props: {
        inCart: {
            type: Boolean,
            default: false 
        },
        isLoading: {
            type: Boolean,
            required: true
        },
        products: {
            type: Object,
            required: true
        },
        cartItem: {
            type: Array,
            required: true
        },
        loadingProductId: {
            type: Number,
        }
    }
}
</script>