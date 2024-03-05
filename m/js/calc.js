function number(valchk) { 
    var input = $("#price").val().replace(/,/g, ''); 
    var div = $("#divd").val(); 

    if(input == 0) {
        input = input.substring(0, input.length - 1); 
    }

    input += Number(valchk);

    $("#price").val(isComma(input));
    $("#eprice").val(isComma(parseInt(div * input)));
}

function calc() {

    var input = $("#price").val(); 
    
    input = input.replace(/,/g, "");
    
    var str = input.substring(0, input.length - 1);
    
    if (str.length == 0) str = "0";
    
    var result = str.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); 
    
    $("#price").val(result);

    var div = $("#divd").val(); 
    var eprice = parseInt(div * str);
    
    var epriceFormatted = eprice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    
    $("#eprice").val(epriceFormatted);
}
 
 