<template>
    <div class="demo-component">
        <h3>Demo Component</h3>
        <p>This is the Demo component that was missing from the template!</p>
        <div class="demo-content">
            <span class="badge">New</span>
            <p>Component successfully added and working!</p>
        </div>
    </div>
</template>

<script>
export default {
    name: 'Demo',
    mounted() {
        console.log('Demo component mounted')
    }
}
</script>

<style scoped>
.demo-component {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin: 1rem 0;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.demo-component h3 {
    margin-bottom: 0.5rem;
    font-size: 1.3rem;
}

.demo-content {
    margin-top: 1rem;
}

.badge {
    background: rgba(255,255,255,0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
    margin-right: 0.5rem;
}
</style>