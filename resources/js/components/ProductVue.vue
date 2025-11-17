<template>
     <childproduct :compact="true" v-for="product in allProduct" :cart-item="cartItem" :loading-product-id="loadingProductId" :products="product" @add-to-cart="saveToCart"></childproduct>
    
</template>
<script>


export default{
    name:'ProductVue',
    props:{
        allProduct:{
            type: Array,
            default:() =>[]
        },
    },
    computed:{
      
        isLoading(){
            return this.loadingProductId === this.products.id
        },
       
    },
    data(){
        return {
            cartItem : [],
            loadingProductId: null,
        }
    },
   
    methods:{
        saveToCart(product){
            this.loadingProductId = product.id;
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            const index = cart.findIndex(p => p.id === product.id);
            if(index > -1){
                cart[index].quantity += 1;
            }
            localStorage.setItem("cart",JSON.stringify(cart));
            this.loadingProductId = product.id;
            console.log('call----------------',product);
            axios.post('/carts',{ 'product_id': product.id})
            .then(res =>{
                if(!this.cartItem.includes(product.id)){
                    this.cartItem.push(product.id)
                }
                console.log('Added to cart:', res.data);
            }) .catch(error => {
                this.loadingProductId = null;
                console.error(error);
            });
        },
       
    }

}
</script>