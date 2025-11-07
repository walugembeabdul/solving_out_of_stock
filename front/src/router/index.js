import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import DefaultLayout from '@/pages/DefaultLayout.vue'
import Register from '@/pages/Register.vue'
import usersTore from '@/stores/user'
import Login from '@/pages/Login.vue'
import Customer from '@/pages/DashBoards/Customer.vue'
import Admin from '@/pages/DashBoards/Admin.vue'
import Pharmacist from '@/pages/DashBoards/Pharmacist.vue'
import Singleuser from '@/components/Singleuser.vue'
import UpdateUser from '@/pages/UpdateUser.vue'
import CreatePharmacy from '@/pages/pharmacies/CreatePharmacy.vue'
import Singlepharmacy from '@/components/pharmacy/Singlepharmacy.vue'
import AllUsers from '@/components/AllUsers.vue'
import Allpharmacies from '@/components/pharmacy/Allpharmacies.vue'
import PharmacyByUser from '@/components/pharmacy/PharmacyByUser.vue'
import EditPharmacy from '@/components/pharmacy/EditPharmacy.vue'
import AddCategory from '@/pages/category/AddCategory.vue'
import AllCategorie from '@/pages/category/AllCategorie.vue'
import EditCategories from '@/pages/category/EditCategories.vue'
import AddProducts from '@/pages/products/AddProducts.vue'
import Allproducts from '@/components/products/Allproducts.vue'
import Singleproduct from '@/components/products/Singleproduct.vue'
import EditProduvts from '@/components/products/editProduvts.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {path:'/layout',name:'layout',component:DefaultLayout},
    {path:'/register',name:'register',component:Register},
    {path:'/login',name:'login',component:Login},
    {path:'/customer' , name:'customer',component:Customer,meta:{requiresAuth:true}},
    {path:'/single_product/:id' , name:'single_product',component:Singleproduct,meta:{requiresAuth:true}},
    {path:'/all_products' , name:'all_products',component:Allproducts,meta:{requiresAuth:true}},
    {path:'/create_pharmacy' , name:'create_pharmacy',component:CreatePharmacy,meta:{requiresAuth:true}},
    {path:'/pharmacyByUser' , name:'pharmacyByUser',component:PharmacyByUser,meta:{requiresAuth:true}},
    {path:'/admin' , name:'admin',component:Admin,meta:{requiresAuth:true,requiresAdmin:true}},
    {path:'/all_users' , name:'all_users',component:AllUsers,meta:{requiresAuth:true,requiresAdmin:true}},
    {path:'/all_pharmacy' , name:'all_pharmacy',component:Allpharmacies,meta:{requiresAuth:true,requiresAdmin:true}},
    {path:'/update_user/:id' , name:'update_user',component:UpdateUser,meta:{requiresAuth:true,requiresAdmin:true}},
    {path:'/update_pharmacy/:id' , name:'update_pharmacy',component:EditPharmacy,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},
    {path:'/view_categories' , name:'view_categories',component:AllCategorie,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},
    {path:'/edit_products/:id' , name:'edit_products',component:EditProduvts,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},
    {path:'/add_category' , name:'add_category',component:AddCategory,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},
    {path:'/edit_category/:id' , name:'edit_category',component:EditCategories,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},
    {path:'/create_product' , name:'create_product',component:AddProducts,meta:{requiresAuth:true,roles:['Admin','Pharmacist']}},

    {path:'/single_user/:id' , name:'single_user',component:Singleuser,meta:{requiresAuth:true}},//restrict only admin later
    {path:'/single_pharmacy/:id' , name:'single_pharmacy',component:Singlepharmacy,meta:{requiresAuth:true}},//restrict only admin later
    {path:'/pharmacist' , name:'pharmacist',component:Pharmacist,meta:{requiresAuth:true,requiresPharmacist:true}},
    {
      path: '/about',
      name: 'about',meta:{requiresAuth:true,requiresAdmin:true},
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('../views/AboutView.vue'),
    },
  ],
})
router.beforeEach((to,from,next)=>{
  const myuser=usersTore()
  const requiresadmin=to.meta.requiresAdmin
  const needs_login=to.meta.requiresAuth
  const Must_be_pharmacist=to.meta.requiresPharmacist
  if(to.name==='login'|| to.name==='register'){
    return next();
  }
  // if(from.name==='register' && to.name !== 'login'){
  //   return next({name:'login'})
  // }
  if(needs_login && ! myuser?.is_logged_in){
  return next({name:'login'})
}
if(Must_be_pharmacist && !myuser?.is_pharmacist){
  return next({name:'login'})
}
if(requiresadmin && !myuser?.is_admin){
  return next({name:'login'})
}
return next();
})


export default router
