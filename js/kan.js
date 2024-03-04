function JS_Obj(obj)
{ 
	document.write(obj); 
} 

function JS_Flash(id, swf, width, height)
{
	obj="<object classid='clsid:d27cdb6e-ae6d-11cf-96b8-444553540000' codebase='http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,0,0' width='"+width+"' height='"+height+"' id='"+id+"' align='middle'>";
	obj+="<param name='allowScriptAccess' value='sameDomain' />";
	obj+="<param name='movie' value='"+swf+"'/>";
	obj+="<param name='quality' value='high' />";
	obj+="<embed src='"+swf+"' quality='high' width='"+width+"' height='"+height+"' name='"+id+"' align='middle' allowScriptAccess='sameDomain' type='application/x-shockwave-flash' pluginspage='http://www.macromedia.com/go/getflashplayer' />";
	obj+="</object>";

	document.write(obj);
}

function Move(url)
{
	location.replace(url);
}

function CenterOpen(url,name,width,height,scroll){ // 중앙 오픈창
	xposition = (self.screen.width/2) - (width/2);
	yposition = -10;
	position = "left=" + xposition + ",top=" + yposition + ",width="+width+",height="+height+",scrollbars="+scroll;
	window.open(url,name, position);
}

function LeftOpen(url,name,width,height,scroll){ //
	position = "left=1,top=1,width="+width+",height="+height+",scrollbars="+scroll;
	window.open(url,name, position);
}

function mDelete(url)
{
	if(confirm('삭제할 경우 서브 페이지의 데이타도 사라지게 됩니다.\n\n그래도 삭제하시겠습니까?')==false) return false;
	else location.replace(url);
}

function isDelete(url)
{
	if(confirm('정말 삭제하시겠습니까?')==false) return false;
	else location.replace(url);
}

function isConfirm(msg, url)
{
	if(confirm(msg)==false) return false;
	else location.replace(url);
}

function ValueChk(fn,err){
	if(!fn.value){
		alert(err); fn.focus();
		return false;
	}else{
		return true;
	}
}

function RadioChk(fn,err){
	for(var i=0; i<fn.length; i++){
		if(fn[i].checked==true) break;
	}

	if(i==fn.length){
		alert(err); fn[0].focus();
		return false;
	}
}

function AllRadioChk(fn)
{
	var cnt_ele=fn.elements.length;
	var chk=0;
	
	for(ii=0; ii<cnt_ele; ii++)
	{
		 if(fn.elements[ii].type=='radio')
		{
			 if(fn.elements[ii].checked==false) chk++;
		}
	}

	return chk;
}

function CheckBoxChk(fn)
{
	var cnt_ele=fn.elements.length;
	var chk=0;
	
	for(ii=0; ii<cnt_ele; ii++)
	{
		if(fn.elements[ii].type=='checkbox')
		{
			 if(fn.elements[ii].checked==true) chk++;
		}
		/*if(fn.elements[ii].name=='bett[]')
		{
			 if(fn.elements[ii].checked==true) chk++;
		}*/
	}

	return chk;
}

function NumChk(fn,err){
    var count=0 
    
	for (i=0;i<fn.value.length;i++){ 
		if(fn.value.charAt(i)<'0' || fn.value.charAt(i)>'9') 
			count++ 
    } 

	if(count!=0){
		alert(err); fn.focus();
		return false; 
    }else return true; 
} 

function isWarn(msg)
{
	alert(msg);
}
/*
function ifr(div, id, seq)
{
	var ele = document.getElementById(id); 
	var isrc='';
	var high='';

	switch(div)
	{
		case 'win' : isrc='./frm_win.php?Seq='+seq; high=10; break;
		case 'rec' : isrc='./frm_rec.php?Seq='+seq; high=10; break;
		case 'ord' : isrc='./frm_order.php?Seq='+seq; height=10; break;
		case 'wtlpoint' : isrc='./bett/frm_wtl.php?Seq='+seq; high=10; break;
	}

console.log('test77');

	if(ele.style.display == 'none') ele.style.display=""; else ele.style.display = 'none';
	ele.style.height=high;
	ele.innerHTML="<iframe src='"+isrc+"' width='100%' height='100%' name='i"+div+"' scrolling='no' frameborder='0' onload='this.style.height=this.contentWindow.document.body.scrollHeight;'></iframe>";
}
 */
function isComma(h,d)
{  
	
	var e=String(h).replace(/,/g,""),g="",c="";
	if(e.indexOf(".")!=-1){e=e.split(".")[0]}
	if(Number(e)<0){g="-";e=String(Math.abs(e))}
	d=(d)?d:3;var b=e.length,a=b%d,f=b-d+1;a=(a==0)?d:a;
	if(b<=d||d<1){return String(h).replace(/,/g,"")}
	c=e.substring(0,a);
	while(a<=f){c+=","+e.substring(a,a+3);a+=d}
	if(String(h).indexOf(".")!=-1){c+=("."+String(h).split(".")[1])}
	return g+c
}

function notComma(num)
{
    var str_temp = "";
    var str_len = num.length;

    for( var i=0 ; i < str_len ; i++){
        if( num.charAt(i) != ',' ){
            str_temp = str_temp + num.charAt(i);
        }else{
            continue;
        }
    }
    return str_temp;
}

function Calendar(fld, cur_date, delimiter, opt)
{
	if (!opt) opt = "left=50, top=50, width=240, height=230, scrollbars=0,status=0,resizable=0";
	win_open("/board/calendar.php?fld="+fld+"&cur_date="+cur_date+"&delimiter="+delimiter, "kanCalendar", opt);
}

function CheckSearch(fn)
{
	/*if(ValueChk(fn.Skey,'검색어를 입력해 주시기 바랍니다')==false) return false;
	else return true;*/
}

function setStatus()
{
	setTimeout("setStatus()",1);
	window.status=" ";
}

function win_sms(id)
{
	win_open('/sms/sms.php?mb_id='+id, "winSMS", "left=50, top=50, width=200, height=300, scrollbars=0");
}

function popOpen(url,name,xposition,yposition, xsize, ysize, scroll)
{
        var xposition;
        var yposition;
        var position;
        position = "left=" + xposition + ",top=" + yposition + ",width=" + xsize + ",height=" + ysize + ",scrollbars=" + scroll;
        window.open(url, name, position);
}

function put_flash( src, w, h ) {
   document.write( '<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0" width="'+w+'" height="'+h+'">\n'+
  '<param name="movie" value="'+src+'">\n'+
  '<param name="quality" value="high">\n'+
  '<param name="wmode" value="transparent">\n'+
  '<param name="menu" value="false">\n'+
  '<embed src="'+src+'" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="'+w+'" height="'+h+'"></embed>\n'+
'</object>' );
}

