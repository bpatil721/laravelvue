// Auto-register all components
import { defineAsyncComponent } from 'vue'

// Function to auto-register components
export function autoRegisterComponents(app) {
    // Get all component files
    const componentFiles = import.meta.glob('./**/*.vue', { eager: true })
    
    // Register each component
    Object.entries(componentFiles).forEach(([path, component]) => {
        // Extract component name from file path
        const componentName = path
            .split('/')
            .pop()
            .replace(/\.\w+$/, '') // Remove file extension
        
        // Register component globally
        app.component(componentName, component.default || component)
        
        console.log(`Component registered: ${componentName}`)
    })
}

// Alternative: Manual registration for better control
export function registerComponents(app) {
    // Import components
    const HelloVue = defineAsyncComponent(() => import('./HelloVue.vue'))
    const ExmVue = defineAsyncComponent(() => import('./ExmVue.vue'))
    
    // Register components
    app.component('HelloVue', HelloVue)
    app.component('ExmVue', ExmVue)
    
    console.log('Components registered successfully')
}
