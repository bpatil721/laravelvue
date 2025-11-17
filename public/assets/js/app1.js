import { createApp } from 'vue';

console.log('✅ Vue script loaded!');

const app = createApp({
    template: `<h1 style="color:blue">✅ Vue is working</h1>`
});

app.mount('#app');
