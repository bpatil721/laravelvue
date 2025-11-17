<template>
    <div class="example-component">
        <h3>New Component Example</h3>
        <p>This shows how to create and use new components</p>
        <div class="card">
            <h4>Component Features:</h4>
            <ul>
                <li>Reusable across the application</li>
                <li>Self-contained with scoped styles</li>
                <li>Easy to maintain and test</li>
                <li>Follows Vue.js best practices</li>
            </ul>
        </div>
    </div>
</template>

<script>
export default {
    name: 'Example',
    props: {
        title: {
            type: String,
            default: 'Example Component'
        }
    },
    mounted() {
        console.log('Example component mounted')
    }
}
</script>

<style scoped>
.example-component {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    margin: 1rem 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.example-component h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.card {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 1rem;
    margin-top: 1rem;
}

.card h4 {
    color: #495057;
    margin-bottom: 0.5rem;
}

.card ul {
    list-style: none;
    padding: 0;
}

.card li {
    padding: 0.25rem 0;
    color: #6c757d;
    position: relative;
    padding-left: 1.5rem;
}

.card li:before {
    content: "✓";
    color: #28a745;
    position: absolute;
    left: 0;
    font-weight: bold;
}
</style>
