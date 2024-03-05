function c_resetCoin(){
	$("#price").val('0');		
}

function e_resetCoin(){
	$("#ex_price").val('0');		
}

function c_selChk(val) {
 
  var price = $("#price").val();
  price = Number(notComma(price));

  price = price + Number(val);

  $("#price").val(isComma(price));
  
}

function e_selChk(val) {
 
  var price = $("#ex_price").val();
  price = Number(notComma(price));

  price = price + Number(val);

  $("#ex_price").val(isComma(price));
  
}

function c_number(valchk) { 

    var input = $("#price").val().replace(/,/g, ''); 
  

    if(input == 0) {
        input = input.substring(0, input.length - 1); 
    }

    input += Number(valchk);

    $("#price").val(isComma(input));
   
}

function e_number(valchk) { 

    var input = $("#ex_price").val().replace(/,/g, ''); 
  

    if(input == 0) {
        input = input.substring(0, input.length - 1); 
    }

    input += Number(valchk);

    $("#ex_price").val(isComma(input));
   
}

function c_calc() {

    var input = $("#price").val(); 
    
    input = input.replace(/,/g, "");
    
    var str = input.substring(0, input.length - 1);
    
    if (str.length == 0) str = "0";
    
    var result = str.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); 
    
    $("#price").val(result);

}

function e_calc() {

    var input = $("#ex_price").val(); 
    
    input = input.replace(/,/g, "");
    
    var str = input.substring(0, input.length - 1);
    
    if (str.length == 0) str = "0";
    
    var result = str.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); 
    
    $("#ex_price").val(result);

}
 
 