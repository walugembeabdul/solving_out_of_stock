
import axiosClient from "@/axios";
import { defineStore } from "pinia";
const usemyproducts=defineStore('product',{
    state:()=>({
        products:[],
        product:null,
        query:null,
        related_products:[],
        expired_product:[],
        product_history:''
    }),
    getters:{

    },
    actions:{
        async fetchProducts(query=''){
            try {
                const resp=await axiosClient.get('/api/products/get',{params:{query}})
    this.products=resp.data.product
    console.log(resp.data)                
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        async fetchproductById(id){
            try {
                const resp=await axiosClient.get(`/api/products/${id}/one`)
                this.product=resp.data.product
                this.related_products=resp.data.related_product
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        ///getting previous info for a product before update
        async fetchproductHistory(id){
            try {
                const resp=await axiosClient.get(`/api/products/${id}/history`)
                this.product_history=resp.data.producthistory
            } catch (error) {
                 console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        async searchproducts(query){
            try {
                this.query=query
                await this.fetchProducts(query)
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        async createproducts(form){
            try {
                const resp =await axiosClient.post('/api/products/create',form)
                this.products.push(resp.data.products)
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        async deleteProduct(id){
            try {
                await axiosClient.delete(`/api/products/${id}/delete`)
                this.products=this.products.filter((yt)=>yt.id !== id)
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        },
        async updateProduct(id,form){
            try {
                const resp = await axiosClient.put(`/api/products/${id}/edit`,form)
                const index =this.products.findIndex((yt)=>yt.id===id)
                if(index !== -1){
                   this.product.splice(index, 1, resp.data.product)
                }
                return resp.data.product
            } catch (error) {
                console.error(error.response?.data || error)
                throw error.response?.data || error
            }
        }
    }
});
export default usemyproducts