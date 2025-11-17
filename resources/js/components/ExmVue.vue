<template>
    <div class="exm-vue">
        <h2>Example Vue Component</h2>
        <p>This is the ExmVue component with professional styling</p>
        <button @click="incrementCount" class="btn-primary">
            Clicked {{ count }} times
        </button>
    </div>
</template>

<script>
export default {
    name: 'ExmVue',
    data() {
        return {
            count: 0
        }
    },
    methods: {
        incrementCount() {
            this.count++
        }
    },
    mounted() {
        console.log('ExmVue component mounted')
    }
}
</script>

<style scoped>
.exm-vue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin: 1rem 0;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.exm-vue h2 {
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.btn-primary {
    background: rgba(255,255,255,0.2);
    border: 2px solid rgba(255,255,255,0.3);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}
</style>
