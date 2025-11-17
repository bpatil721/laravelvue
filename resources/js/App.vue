<template>
    <div id="app">
        <header class="app-header">
            <h1>Laravel + Vue Professional Setup</h1>
        </header>
        
        <main class="app-main">
            <Home />
        </main>
        
        <footer class="app-footer">
            <p>&copy; 2024 Your App</p>
        </footer>
    </div>
</template>

<script>
import Home from './components/Home.vue'

export default {
    name: 'App',
    components: {
        Home
    },
    mounted() {
        console.log('App component mounted successfully');
    }
}
</script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

.app-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.app-main {
    min-height: 70vh;
    padding: 2rem;
}

.app-footer {
    background: #f8f9fa;
    padding: 1rem;
    text-align: center;
    border-top: 1px solid #dee2e6;
}
</style>
