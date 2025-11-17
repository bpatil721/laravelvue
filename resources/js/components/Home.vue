<template>
    <div class="home">
        <div class="container">
            <h1>Welcome to Your Laravel + Vue App</h1>
            <p class="subtitle">Professional setup with automatic component registration</p>
            
            <div class="components-demo">
                <HelloVue />
                <ExmVue />
                <Example />
                <Demo />
            </div>
            
            <LearningPath />
            
            <div class="features">
                <h3>Features:</h3>
                <ul>
                    <li>✅ Automatic component registration</li>
                    <li>✅ Professional project structure</li>
                    <li>✅ Modular component architecture</li>
                    <li>✅ Clean and maintainable code</li>
                    <li>✅ No manual component registration needed</li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script>
import HelloVue from './HelloVue.vue'
import ExmVue from './ExmVue.vue'
import Example from './Example.vue'
import Demo from './Demo.vue'
import LearningPath from './LearningPath.vue'


export default {
    name: 'Home',
    components: {
        HelloVue,
        ExmVue,
        Example,
        Demo,
        LearningPath
    },
    mounted() {
        console.log('Home component mounted')
    }
}
</script>

<style scoped>
.home {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.container {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

h1 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 0.5rem;
}

.subtitle {
    text-align: center;
    color: #7f8c8d;
    margin-bottom: 2rem;
    font-size: 1.1rem;
}

.components-demo {
    margin: 2rem 0;
}

.features {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1.5rem;
    margin-top: 2rem;
}

.features h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.features ul {
    list-style: none;
    padding: 0;
}

.features li {
    padding: 0.5rem 0;
    color: #34495e;
}
</style>
