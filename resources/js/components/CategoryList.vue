        <template>
                <ul class="list-unstyled">
                        <li>
                            <div v-for='cat in categories' class="categories-item">
                                <a href="#" class="text-dark" @click.prevent="filterByCategory(cat.id)"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                    {{ cat.name }}</a>
                                <span>{{ cat.products.length }}</span>
                            </div>
                        </li>                           
                    </ul>
        </template>
        <script>
        export default{
            name:'CategoryList',
            props:{
                categories:{
                    type:Array,
                    default:()=>[]
                }
            },
            mounted(){
                console.log('CategoryList mounted', this.getCategories());
            },
            methods:{
                getCategories(){
                    return this.categories;
                },
                filterByCategory(id){
                    console.log('filterByCategory', id);   
                    this.$emit('filter-by-category', id);
                }
            }
        };
        </script>