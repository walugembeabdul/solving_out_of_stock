

import axiosClient from "@/axios";
import { defineStore } from "pinia";
const usemyCategory=defineStore('category',{
    state:()=>({
        categories:[],
        category:null,
        query:null
    }),
    getters:{

    },
    actions:{
async addCategory(form){
    try {
        const resp=await axiosClient.post('/api/categories',form)
        this.categories.push(resp.data.categories)
        console.log(resp.data)
    } catch (error) {
        console.error(error.response.data || error)
        throw error.response.data || error
    }
},
 async getCategories(query=''){
    try {
        const resp=await axiosClient.get('/api/categories',{
            params:{query}
        })
        this.categories=resp.data.categories
        console.log(resp.data)
        
    } catch (error) {
        console.error(error.response.data || error)
        throw error.response.data || error
    }
 },
 async searchcategory(query){
    try {
        this.query=query
        await this.getCategories(query)
    } catch (error) {
        
    }
 },
 async deleeteCategory(id){
    try {
        await  axiosClient.delete(`/api/categories/${id}/delete`)
      this.categories=  this.categories.filter((yt)=>yt.id !== id)
    } catch (error) {
        console.error(error.response?.data || error)
        throw error.response?.data || error
    }
 },
 async fetchCategoryByid(id){
    try {
        const resp=await axiosClient.get(`/api/categories/${id}`)
        this.category=resp.data.category
    } catch (error) {
        console.error(error.response.data || error)
        throw error.response.data || error
    }
 },
 async Editcategory(id,form){
    try {
        const resp=await axiosClient.put(`/api/categories/${id}/edit`,form)
        const index=this.categories.findIndex((yt)=>yt.id===id)
        if(index !==-1){
            this.categories[index]=resp.data.category
        }
    } catch (error) {
        console.error(error.response.data || error)
        throw error.response.data || error
    }
 }
    }
});
export default usemyCategory;