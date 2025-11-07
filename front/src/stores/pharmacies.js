

import axiosClient from "@/axios";
import { defineStore } from "pinia";
const usePharmacyStore=defineStore('mypharmacies',{
    state:()=>({
        pharmacies:[],
        query:null,
        pharmacy:'',
    }),
    actions:{
        async fetchPharmacies(query=''){
            try {
                const resp=await axiosClient.get('/api/pharmacies',
                    {params:{query}
                })
                this.pharmacies=resp.data.pharmacies
                console.log(resp.data)
                
            } catch (error) {
                console.error(error?.response?.data || error)
                throw console.error(error?.response?.data || error)

            }
        },
        async createPharmacy(form){
            try {
                const resp=await axiosClient.post('/api/pharmacies',form)
                this.pharmacies.push(resp.data.pharmacy)
                console.log(resp.data)
            } catch (error) {
                console.error(error?.response?.data || error)
                throw console.error(error?.response?.data || error)
            }
        },
        async searchForpharmacy(query){
            try {
                this.query=query
                await this.fetchPharmacies(query)
            } catch (error) {
                 console.error(error?.response?.data || error)
                throw console.error(error?.response?.data || error)
            }
        },
        async fetchPharmacyById(id){
            try {
             const resp=   await axiosClient.get(`/api/pharmacies/single/pharmacy/${id}`)
             this.pharmacy=resp.data.pharmacy
             console.log(resp.data)
            } catch (error) {
               console.error(error?.response?.data|| error)
               throw  error?.response?.data|| error
            }
        },
        //fetching only pharmacy created by logged in pharmacist
        async fetchPharmacyCreated(){
            try {
                const resp= await axiosClient.get('/api/pharmacies/created/')
                this.pharmacies=resp.data.pharmacy
                console.log(resp.data)
            } catch (error) {
                console.error(error?.response?.data|| error)
               throw  error?.response?.data|| error
            }
        },
        ///editing pharmacy details
        async  UpdateMypharmacy(id,form){
            try {
                const resp=await axiosClient.put(`/api/pharmacies/update/pharmacy/${id}`,form, {headers: {
        'Content-Type': 'multipart/form-data',
        
      },
    });
    const updated =resp.data.pharmacy
                const index=this.pharmacies.findIndex((yt)=>yt.id===id)
                if(index !==-1){
                    this.pharmacies.splice[index,1,updated]
                }
                 // ✅ Also update currently loaded pharmacy (for detail/edit page)
    if (this.pharmacy && this.pharmacy.id === id) {
      this.pharmacy = updated;
    }
                console.log(resp.data)
            } catch (error) {
                console.error(error?.response?.data|| error)
               throw  error?.response?.data|| error
            }
        },
        ///deleting pharmacy details
        async deleteMyPharmacy(id){
            try {
               await axiosClient.delete(`/api/pharmacies/delete/pharmacy/${id}`)
                this.pharmacies=this.pharmacies.filter((yt)=>yt.id !==id)
                if(this.pharmacy && this.pharmacy.id===id){
                    this.pharmacy=null
                }
            } catch (error) {
                console.error(error?.response?.data|| error)
               throw  error?.response?.data|| error
            }
        }
    }
});
export default usePharmacyStore