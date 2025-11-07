import axiosClient from "@/axios";
import { defineStore } from "pinia";

const usersTore=defineStore('myusers',{
state:()=>({
    users:[],
    user:'',
    query:null,
    role:null
}),
getters:{
    is_logged_in:(state)=>!!state.user,
    is_admin:(state)=>state.role==='admin',
    is_cashier:(state)=>state.role==='cashier',
    is_pharmacist:(state)=>state.role==='pharmacist',
    is_deliver:(state)=>state.role==='delivery',
    is_customer:(state)=>state.role==='customer',
    is_inventory:(state)=>state.role==='inventory',

},
actions:{
//get logged in user
async fetchlogedinUser(){
    try {
        const resp=await axiosClient.get('/api/user/logedin')
        this.user=resp.data.user
        this.role=resp.data.user.role
        console.log(resp.data)
    } catch (error) {
        console.error(error?.response?.data || error)
        throw error?.response?.data || error
    }

},

    //fetch all users
    async fetchUsers(query=''){
        try {
     const resp= await axiosClient.get('/api/users',{params:{query}})
     this.users=resp.data.user
     this.role=resp.data.user.role
     console.log(resp.data)
            
        } catch (error) {
           console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    //search function for users basing on email ,name or role
    async serchUsers(query){
        this.query=query
       await this.fetchUsers(query)
    },
    //get user details
    async fetchuserByid(id){
        try {
            const resp=await axiosClient.get(`/api/users/${id}`)
            this.user=resp.data.user
            this.role=resp.data.user.role
            console.log(resp.data)
        } catch (error) {
            console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    //register new user
    async registeruser(form){
        try {
          const resp =  await axiosClient.post('/api/users/register',form)
            this.users.push(resp.data.user)
        } catch (error) {
            console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    //login a user and store the token
    async loginuser(form){
        try {
            const resp=await axiosClient.post('/api/users',form)
            this.user=resp.data.user
            this.role=resp.data.user.role
            if(resp.data.token){
  localStorage.setItem('token',resp.data.token)
            }
          
        } catch (error) {
            console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    //logout the user
    async logoutuser(){
        try {
            await axiosClient.post('/api/user/logout')
            localStorage.removeItem('token')
            this.user=null
            this.role=null
        } catch (error) {
            console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    async updatemyuser(id,form){
        try {
            const resp=await axiosClient.put(`/api/users/update/${id}`,form)
            const index=this.users.findIndex((yt)=>yt.id ===id)
            if(index !==-1){
                this.users[index]=resp.data.user
            }
        } catch (error) {
            console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    },
    async deletemyUser(id){
        try {
            const resp=await axiosClient.delete(`/api/users/delete/${id}`)
            this.users=this.users.filter((yt)=>yt.id !== id)
        } catch (error) {
             console.error(error.response?.data || error) 
           throw error.response?.data || error
        }
    }
}

});
export default usersTore