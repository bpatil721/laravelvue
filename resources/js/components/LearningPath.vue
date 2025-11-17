<template>
    <div class="learning-path">
        <h2>Vue.js + Laravel Learning Path</h2>
        
        <!-- Vue.js Basics Section -->
        <div class="section">
            <h3>1. Vue.js Fundamentals</h3>
            <div class="concept-grid">
                <div class="concept-card" @click="showConcept('data-binding')">
                    <h4>Data Binding</h4>
                    <p>Learn how to bind data between template and script</p>
                    <div class="example" v-if="activeConcept === 'data-binding'">
                        <code>{{ message }}</code>
                        <input v-model="message" placeholder="Type here...">
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('methods')">
                    <h4>Methods</h4>
                    <p>Handle user interactions and events</p>
                    <div class="example" v-if="activeConcept === 'methods'">
                        <button @click="incrementCounter">Count: {{ counter }}</button>
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('computed')">
                    <h4>Computed Properties</h4>
                    <p>Derived data that updates automatically</p>
                    <div class="example" v-if="activeConcept === 'computed'">
                        <input v-model="firstName" placeholder="First Name">
                        <input v-model="lastName" placeholder="Last Name">
                        <p>Full Name: {{ fullName }}</p>
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('watchers')">
                    <h4>Watchers</h4>
                    <p>React to data changes</p>
                    <div class="example" v-if="activeConcept === 'watchers'">
                        <input v-model="searchTerm" placeholder="Search...">
                        <p v-if="searchHistory.length > 0">Recent searches: {{ searchHistory.join(', ') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laravel Integration Section -->
        <div class="section">
            <h3>2. Laravel + Vue.js Integration</h3>
            <div class="concept-grid">
                <div class="concept-card" @click="showConcept('api-calls')">
                    <h4>API Calls</h4>
                    <p>Make HTTP requests to Laravel backend</p>
                    <div class="example" v-if="activeConcept === 'api-calls'">
                        <button @click="fetchData">Fetch Data</button>
                        <div v-if="apiData">
                            <pre>{{ JSON.stringify(apiData, null, 2) }}</pre>
                        </div>
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('forms')">
                    <h4>Form Handling</h4>
                    <p>Submit forms to Laravel controllers</p>
                    <div class="example" v-if="activeConcept === 'forms'">
                        <form @submit.prevent="submitForm">
                            <input v-model="formData.name" placeholder="Name" required>
                            <input v-model="formData.email" type="email" placeholder="Email" required>
                            <button type="submit">Submit</button>
                        </form>
                        <p v-if="formMessage" :class="formMessage.type">{{ formMessage.text }}</p>
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('validation')">
                    <h4>Validation</h4>
                    <p>Client and server-side validation</p>
                    <div class="example" v-if="activeConcept === 'validation'">
                        <input v-model="email" @blur="validateEmail" placeholder="Email">
                        <span v-if="emailError" class="error">{{ emailError }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Concepts -->
        <div class="section">
            <h3>3. Advanced Vue.js Concepts</h3>
            <div class="concept-grid">
                <div class="concept-card" @click="showConcept('components')">
                    <h4>Component Communication</h4>
                    <p>Props, events, and emit</p>
                    <div class="example" v-if="activeConcept === 'components'">
                        <ChildComponent 
                            :message="parentMessage" 
                            @update-message="updateParentMessage"
                        />
                    </div>
                </div>
                
                <div class="concept-card" @click="showConcept('lifecycle')">
                    <h4>Lifecycle Hooks</h4>
                    <p>Component lifecycle management</p>
                    <div class="example" v-if="activeConcept === 'lifecycle'">
                        <p>Component mounted: {{ isMounted }}</p>
                        <p>Data loaded: {{ dataLoaded }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Learning Resources -->
        <div class="section">
            <h3>Learning Resources</h3>
            <div class="resources">
                <div class="resource-card">
                    <h4>Official Documentation</h4>
                    <ul>
                        <li><a href="https://vuejs.org/guide/" target="_blank">Vue.js Guide</a></li>
                        <li><a href="https://laravel.com/docs" target="_blank">Laravel Documentation</a></li>
                    </ul>
                </div>
                
                <div class="resource-card">
                    <h4>Practice Projects</h4>
                    <ul>
                        <li>Todo App with CRUD operations</li>
                        <li>User authentication system</li>
                        <li>Real-time chat application</li>
                        <li>E-commerce product catalog</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import ChildComponent from './ChildComponent.vue'

export default {
    name: 'LearningPath',
    components: {
        ChildComponent
    },
    data() {
        return {
            activeConcept: null,
            message: 'Hello Vue.js!',
            counter: 0,
            firstName: '',
            lastName: '',
            searchTerm: '',
            searchHistory: [],
            apiData: null,
            formData: {
                name: '',
                email: ''
            },
            formMessage: null,
            email: '',
            emailError: '',
            parentMessage: 'Message from parent',
            isMounted: false,
            dataLoaded: false
        }
    },
    computed: {
        fullName() {
            return `${this.firstName} ${this.lastName}`.trim()
        }
    },
    watch: {
        searchTerm(newValue) {
            if (newValue && !this.searchHistory.includes(newValue)) {
                this.searchHistory.push(newValue)
            }
        }
    },
    methods: {
        showConcept(concept) {
            this.activeConcept = this.activeConcept === concept ? null : concept
        },
        incrementCounter() {
            this.counter++
        },
        async fetchData() {
            try {
                // Simulate API call
                const response = await fetch('/api/example')
                this.apiData = { message: 'Data fetched successfully', timestamp: new Date() }
            } catch (error) {
                this.apiData = { error: 'Failed to fetch data' }
            }
        },
        submitForm() {
            // Simulate form submission
            if (this.formData.name && this.formData.email) {
                this.formMessage = { type: 'success', text: 'Form submitted successfully!' }
                this.formData = { name: '', email: '' }
            } else {
                this.formMessage = { type: 'error', text: 'Please fill all fields' }
            }
        },
        validateEmail() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            if (!this.email) {
                this.emailError = ''
            } else if (!emailRegex.test(this.email)) {
                this.emailError = 'Please enter a valid email address'
            } else {
                this.emailError = ''
            }
        },
        updateParentMessage(message) {
            this.parentMessage = message
        }
    },
    mounted() {
        this.isMounted = true
        // Simulate data loading
        setTimeout(() => {
            this.dataLoaded = true
        }, 1000)
    }
}
</script>

<style scoped>
.learning-path {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.learning-path h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 2rem;
}

.section {
    margin-bottom: 3rem;
}

.section h3 {
    color: #34495e;
    border-bottom: 2px solid #3498db;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
}

.concept-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.concept-card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: transform 0.2s ease;
}

.concept-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.concept-card h4 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.concept-card p {
    color: #7f8c8d;
    margin-bottom: 1rem;
}

.example {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 1rem;
    margin-top: 1rem;
}

.example code {
    background: #e9ecef;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-family: monospace;
}

.example input, .example button {
    margin: 0.5rem;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.example button {
    background: #3498db;
    color: white;
    border: none;
    cursor: pointer;
}

.example button:hover {
    background: #2980b9;
}

.error {
    color: #e74c3c;
    font-size: 0.9rem;
}

.success {
    color: #27ae60;
}

.resources {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.resource-card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.resource-card h4 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.resource-card ul {
    list-style: none;
    padding: 0;
}

.resource-card li {
    padding: 0.5rem 0;
    color: #34495e;
}

.resource-card a {
    color: #3498db;
    text-decoration: none;
}

.resource-card a:hover {
    text-decoration: underline;
}
</style>
