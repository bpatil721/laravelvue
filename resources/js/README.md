# Vue.js Professional Structure

This directory contains the Vue.js frontend application with a professional, scalable structure.

## Directory Structure

```
resources/js/
├── App.vue                 # Root Vue component
├── app.js                  # Vue app entry point
├── bootstrap.js            # Bootstrap file
├── components/             # Vue components
│   ├── index.js           # Component registration utilities
│   ├── Home.vue           # Home page component
│   ├── HelloVue.vue       # Example component
│   └── ExmVue.vue         # Example component
├── pages/                  # Page components (for routing)
├── layouts/                # Layout components
├── mixins/                 # Vue mixins
├── plugins/                # Vue plugins
├── store/                  # Vuex store (if using)
└── utils/                  # Utility functions
```

## Component Registration

### Method 1: Manual Registration (Recommended for small projects)
Components are imported and registered manually in their parent components:

```javascript
// In Home.vue
import HelloVue from './HelloVue.vue'
import ExmVue from './ExmVue.vue'

export default {
    components: {
        HelloVue,
        ExmVue
    }
}
```

### Method 2: Auto Registration (For larger projects)
Use the `autoRegisterComponents` function in `components/index.js`:

```javascript
// In app.js
import { autoRegisterComponents } from './components'
autoRegisterComponents(app)
```

## Best Practices

1. **Component Naming**: Use PascalCase for component names
2. **File Structure**: One component per file
3. **Scoped Styles**: Use `scoped` attribute for component-specific styles
4. **Props Validation**: Always validate props in components
5. **Event Handling**: Use kebab-case for event names
6. **Composition**: Prefer composition over inheritance

## Adding New Components

1. Create a new `.vue` file in the appropriate directory
2. Import and register it in the parent component
3. Use proper naming conventions
4. Add documentation if needed

## Development

```bash
# Compile assets
npm run dev

# Watch for changes
npm run watch

# Production build
npm run production
```
