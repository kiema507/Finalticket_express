import axios from "axios"

export default {
    data(){
        return{

        }
    },
    methods:{
        async callapi(method,url, objet){
            try{
                return await axios({
                    method: method,
                    url: url,
                    data: objet
                });
            } catch(e){
                return e.response;
            }
        }
    }
}