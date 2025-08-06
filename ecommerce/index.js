function validateForm(ev){
    ev.preventDefault()
    let hasError=false
    let div=document.getElementById("div")
    let formElementLength=document.forms['formProduct'].elements.length
    let information=document.forms['formProduct'].elements
    let khali=''

    for(let i=0;i<formElementLength-1;i++){
        if(information[i].value==""){
        khali+=information[i].name+"is empty"+"</br>"
        hasError=true
        }
    }
div.innerHTML=khali

if(!hasError){
    document.forms['formProduct'].submit()
}
}