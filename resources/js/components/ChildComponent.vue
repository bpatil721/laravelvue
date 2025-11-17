<template>
    <div class="child-component">
        <h4>Child Component</h4>
        <p>Message from parent: <strong>{{ message }}</strong></p>
        <input v-model="newMessage" placeholder="Type new message">
        <button @click="updateMessage">Update Parent</button>
    </div>
</template>

<script>
export default {
    name: 'ChildComponent',
    props: {
        message: {
            type: String,
            required: true
        }
    },
    data() {
        return {
            newMessage: ''
        }
    },
    methods: {
        updateMessage() {
            if (this.newMessage.trim()) {
                this.$emit('update-message', this.newMessage)
                this.newMessage = ''
            }
        }
    }
}
</script>

<style scoped>
.child-component {
    background: #e8f4fd;
    border: 2px solid #3498db;
    border-radius: 8px;
    padding: 1rem;
    margin: 1rem 0;
}

.child-component h4 {
    color: #2980b9;
    margin-bottom: 0.5rem;
}

.child-component input {
    margin: 0.5rem;
    padding: 0.5rem;
    border: 1px solid #bdc3c7;
    border-radius: 4px;
    width: 200px;
}

.child-component button {
    background: #3498db;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
}

.child-component button:hover {
    background: #2980b9;
}
</style>
