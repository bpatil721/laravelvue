<template>
    <div class="hello-vue">
        <h2>Hello Vue!</h2>
        <p>This is a professionally structured Vue component</p>
    </div>
</template>

<script>
export default {
    name: 'HelloVue',
    mounted() {
        console.log('HelloVue component mounted')
    }
}
</script>

<style scoped>
.hello-vue {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    margin: 1rem 0;
    text-align: center;
}

.hello-vue h2 {
    color: #42b883;
    margin-bottom: 0.5rem;
}
</style>
