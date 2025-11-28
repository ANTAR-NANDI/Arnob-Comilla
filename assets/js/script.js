//start product_details page -> increase, decrease items 
var increaseBtn = document.getElementsByClassName('btn-increase');
var decreaseBtn = document.getElementsByClassName('btn-decrease');
var itemsToBuy = document.getElementById('num_of_items');

function increaseValueBtn(){
    var numero = Number(itemsToBuy.value)+1;
    itemsToBuy.value = numero;
}
function decreaseValueBtn(){
    if(itemsToBuy.value == 1)
    {
   alert("Minimum Order Quatity is 1 !")
    }
    else{
    var numero = Number(itemsToBuy.value)-1;
    numero = numero < 0 ? 1 : numero;
    itemsToBuy.value = numero;
    }
    
}
function handleInputChange(){
    let value = Number(itemsToBuy.value);

    if(isNaN(value) || value < 1){
        itemsToBuy.value = 1;
        alert("Minimum Order Quantity is 1!");
    }
}
//end product_details page -> increase, decrease items 
