function noBett(wtl, seq){ //베팅취소
	//이미 체크 해제되어 있는것 return;
	if(document.getElementById(wtl + '_' + seq).checked == false) return; 

	var divd = document.getElementById(wtl + '_' + seq).value; //배당
	var cartDiv = document.getElementById('d_' + seq);
	if(cartDiv){ //카트정리
		cartDiv.style.display = 'none';
		cartDiv.innerHTML = '';
	}
	
	$('#t' + wtl + '_' + seq).removeClass('focus');
	document.getElementById(wtl + '_' + seq).checked = false; //체크박스 취소
	document.getElementById('cc_' + seq).checked = false;		
	Account('-', divd); //배당 재구성
	chkCnt();
	game_disable(seq, '-');
}

function cart(wtl, seq){
	var divd =  document.getElementById(wtl + '_' + seq).value; //배당
	var cart_div = document.getElementById('d_' + seq); //벳카트에 추가되는 div	
	
	if(!cart_div)
		$('#chkd').append("<div id='d_" + seq + "'></div>"); //카트에 추가
	else
		cart_div.style.display = ''; //none 제거
	
	if(seq == 777){//보너스
		
		var b_rate;
		var b_li = " style='width:100%' ";
		var bonus_name = document.getElementById('777_' + wtl).innerHTML;		
		
		if(wtl == 'w') b_rate = document.getElementById('w_' + seq).value;
		else if(wtl == 't') b_rate = document.getElementById('t_' + seq).value;
		else if(wtl == 'l') b_rate = document.getElementById('l_' + seq).value;
		
		var inner = "<div class='cartDiv animated flipInX' style='animation-delay: 0ms; animation-duration: 1000ms; pointer-events: all;'> \
					<table width='100%' id='CartTable2'> \
						<tr><td nowrap align=center class='CartTd1'>&nbsp;&nbsp;" + bonus_name + "</td> \
							<td width='11' class='CartTd1'> \
								<a href='javascript:;' onclick=\"noBett('" + wtl + "', '" + seq + "')\"> \
									<button class='remove-market kjlhRI'></button> \
								</a> \
								<input type='hidden' class='cart_seq' value='" + seq + "'> \
						</td></tr> \
						<tr><td colspan='2' class='CartTd3' data-type='" + wtl + "'> \
							<ul><li " + b_li + " class='betSel'>" + b_rate + "</li></ul> \
						</td></tr> \
					</table></div>";
	}else{
		var l_name_ = document.getElementById('l_name_' + seq).innerHTML;
		var game_name = document.getElementById('name_' + seq).innerHTML;
		var home = document.getElementById('h_' + seq).innerHTML;
		var away = document.getElementById('a_' + seq).innerHTML;	
		var win_rate = document.getElementById('w_' + seq).value;
		var tie_rate = document.getElementById('t_' + seq).value;
		var lost_rate = document.getElementById('l_' + seq).value;
		
		if(tie_rate == '') tie_rate = 'VS';
		
		var win_li = tie_li = lost_li = '';		
		if(wtl == 'w') win_li = "class='betSel'";
		else if(wtl == 't') tie_li = "class='betSel'";
		else if(wtl == 'l') lost_li = "class='betSel'";
		
		//팀 이미지
		var fi = document.getElementById('tr_' + seq).dataset.fi;
		var home_img = document.getElementById('hi_' + fi);
		var away_img = document.getElementById('ai_' + fi);
		if(home_img != null) home = home_img.outerHTML + home;
		if(away_img != null) away = away_img.outerHTML + away;		
		
		var inner = "<div class='cartDiv animated flipInX' style='animation-delay: 0ms; animation-duration: 1000ms; pointer-events: all;'> \
					<table width='100%' id='CartTable2'> \
						<tr><td nowrap align=left class='CartTd1'>&nbsp;&nbsp;" +l_name_ + " - " + game_name + "</td> \
							<td width='11' class='CartTd1'> \
								<a href='javascript:;' onclick=\"noBett('" + wtl + "', '" + seq + "')\"> \
									<button class='remove-market kjlhRI'></button> \
								</a> \
								<input type='hidden' class='cart_seq' value='" + seq + "'> \
						</td></tr> \
						<tr><td colspan='2' nowrap align=left class='CartTd2'>&nbsp;&nbsp;" +home + " VS "+ away + "</td></tr> \
						<tr><td colspan='2' class='CartTd3' data-type='" + wtl + "'> \
							<ul><li " + win_li + " >" + win_rate + "</li> \
								<li " + tie_li + " >" + tie_rate + "</li> \
								<li " + lost_li + " >" + lost_rate + "</li></ul> \
						</td></tr> \
					</table></div>";
	}	
	
	Account('+', divd, wtl, seq);
	document.getElementById('d_' + seq).innerHTML = inner;	
}
String.prototype.trim = function() {
    return this.replace(/^\s+|\s+$/g,"");
}
 
function inArray(val, arrValue) {
	for(i=0; i < arrValue.length; i++) {
		if(arrValue[i] == val) return true;
	}

	return false;
}
Array.prototype.remove = function() {
    var what, a = arguments, L = a.length, ax;
    while (L && this.length) {
        what = a[--L];
        while ((ax = this.indexOf(what)) !== -1) {
            this.splice(ax, 1);
        }
    }
    return this;
};

var choose = [];
function Bett(wtl, seq){	
	var click_fi = document.getElementById('tr_' + seq).dataset.fi.trim();
	var click_marketid = document.getElementById('tr_' + seq).dataset.marketid.trim();
	if( document.getElementById(wtl + '_' + seq).checked == false ){ //체크 안되어있는것 클릭시
		
		var divd =  document.getElementById(wtl + '_' + seq).value; //배당		
		
		if(divd == '1.00' || divd == ''){
			alert('베팅할수 없는 배당입니다.'); return false;
		}
		
		var check_seq, noBett_chk;	
		var click_sport = document.getElementById('tr_' + seq).dataset.sport.trim();
		var click_item = document.getElementById('tr_' + seq).dataset.item.trim();
		var click_kind = document.getElementById('tr_' + seq).dataset.kind.trim();	
		var click_sort = document.getElementById('tr_' + seq).dataset.sort.trim();				
		var check_box = document.getElementsByClassName('bet_chk');		
			
		if(click_item == '1' || click_item == '5' || click_item == '6' ){//축구, 배구, 하키, 롤 - 같은 경기 다른 선택 벳 전부 취소
					
			for(var i=0; i < check_box.length; i++ ){
				if(check_box[i].checked){				
					check_seq = check_box[i].id.split('_')[1];
					check_fi = document.getElementById('tr_' + check_seq).dataset.fi;
					if(click_fi == check_fi){//같은 fi일때만 벳 취소
						noBett(check_box[i].id.split('_')[0], check_seq);
					}
				}
			}
		
		}else{
			
			for(var i=0; i < check_box.length; i++ ){
				if(check_box[i].checked){				
					check_seq = check_box[i].id.split('_')[1];
					check_fi = document.getElementById('tr_' + check_seq).dataset.fi.trim();
					check_kind = document.getElementById('tr_' + check_seq).dataset.kind.trim();
					check_sort = document.getElementById('tr_' + check_seq).dataset.sort.trim();
					//같은 경기이고 
					if(click_fi == check_fi){
						if(inArray("14001",choose[check_fi])){
							if(inArray("14002",choose[check_fi])){
								alert('베팅 불가능한 조합입니다.'); return false;
							} else if(click_marketid == 14003){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(inArray("14003",choose[check_fi])){
							if(click_marketid == 14002 && !inArray("14001",choose[check_fi])){

							} else if(click_marketid == 14001 && !inArray("14002",choose[check_fi])){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						}  else if(inArray("14002",choose[check_fi])){
							if(click_marketid == 14003){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(inArray("16001",choose[check_fi])){
							if(inArray("16002",choose[check_fi])){
								alert('베팅 불가능한 조합입니다.'); return false;
							} else if(click_marketid == 16003){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(inArray("16003",choose[check_fi])){
							if(click_marketid == 16002 && !inArray("16001",choose[check_fi])){

							} else if(click_marketid == 14001 && !inArray("16002",choose[check_fi])){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						}  else if(inArray("16002",choose[check_fi])){
							if(click_marketid == 16003){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						}  else if(inArray("16005",choose[check_fi])){
							if(click_marketid == 16006){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(inArray("16006",choose[check_fi])){
							if(click_marketid == 16005){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(click_marketid == 16005){
							if(inArray("16006",choose[check_fi]) || !choose[check_fi]){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}
						} else if(click_marketid == 16006){
							if(inArray("16005",choose[check_fi]) || !choose[check_fi]){
								
							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}
						} else if(inArray("16008",choose[check_fi])){
							if(click_marketid == 16009){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(inArray("16009",choose[check_fi])){
							if(click_marketid == 16008){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}

						} else if(click_marketid == 16008){
							if(inArray("16009",choose[check_fi]) || !choose[check_fi]){

							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}
						} else if(click_marketid == 16009){
							if(inArray("16008",choose[check_fi]) || !choose[check_fi]){
								
							} else {
								alert('베팅 불가능한 조합입니다.'); return false;
							}
						} else {	
							//전체적용 - 다중 핸디, 다중 언오버이면 하나만 선택되게.

							choose[check_fi].remove(click_marketid);
							noBett(check_box[i].id.split('_')[0], check_seq);

						}
						
						//야구
						if(click_item == '2'){
							/*							
							//핸디, 언오버 조합x
							noBett_chk = false;	
							if(click_kind == '2' && check_kind == '3') noBett_chk = true; //핸디 + 언오버x
							if(click_kind == '3' && check_kind == '2') noBett_chk = true; //언오버 + 핸디x
							if(noBett_chk){
								alert('야구는 핸디와 언오버를 조합할 수 없습니다.'); return false;
							}
							*/							
						}	
						
						//농구
						if(click_item == '3'){
							//전반과 다른게임 조합x
							noBett_chk = false;	
							if(click_kind == '8' && check_kind != '8') noBett_chk = true;
							if(click_kind != '8' && check_kind == '8') noBett_chk = true;
							if(noBett_chk){
								alert('전반과 조합할 수 없습니다.'); return false;
							}	
								
							//첫7점과 1Q 언오버만 조합되게
							noBett_chk = false;
							if(click_kind == '9' && click_sort != '4' && check_kind == '9' && check_sort == '7') noBett_chk = true;
							if(click_kind == '9' && click_sort == '7' && check_kind == '9' && check_sort != '4') noBett_chk = true;
							if(noBett_chk){
								alert('첫7점은 1Q언오버외 조합할수 없습니다.'); return false;
							}
							
							//첫2점슛, 첫3점슛, 첫자유투와 1Q 언오버만 조합되게
							noBett_chk = false;
							if(click_kind == '9' && (click_sort != '4' && click_sort != '5' && click_sort != '6' && click_sort != '8')
							&& (check_kind == '9' && (check_sort == '5' || check_sort == '6' || check_sort == '8' )) ) noBett_chk = true;
							if(click_kind == '9' && (click_sort == '5' || click_sort == '6' || click_sort == '8')
							&& (check_kind == '9' && (check_sort != '4' && check_sort !=  '5' && check_sort != '6' && check_sort != '8' )) ) noBett_chk = true;
							if(noBett_chk){
								alert('첫2점슛, 첫3점슛, 첫자유투는 1Q언오버외 조합할수 없습니다.'); return false;
							}							
						}							
						
						//하키
						if(click_item == '6'){
							/*
							//핸디, 언오버 조합x
							noBett_chk = false;	
							if(click_kind == '2' && check_kind == '3') noBett_chk = true; //핸디 + 언오버x
							if(click_kind == '3' && check_kind == '2') noBett_chk = true; //언오버 + 핸디x
							if(click_kind == '9' && click_sort == '3' && check_kind == '9' && check_sort == '4') noBett_chk = true; //s핸디 + s언오버x
							if(click_kind == '9' && click_sort == '4' && check_kind == '9' && check_sort == '3') noBett_chk = true; //s언오버 + s핸디x
							if(noBett_chk){
								alert('하키는 핸디와 언오버를 조합할 수 없습니다.'); return false;
							}
							*/							
						}						
					}				
				}
			}			
			
			//승무패중 하나만 선택가능하게			
			if(wtl != 'w') noBett('w', seq);
			if(wtl != 't') noBett('t', seq);
			if(wtl != 'l') noBett('l', seq);
			
		}
		
		//해당 벳 클릭처리
		$('#t' + wtl + '_'+seq).addClass('focus');
		document.getElementById(wtl + '_' + seq).checked = true;
		document.getElementById('cc_' + seq).checked = true;		
		//카트 등록
					console.log(click_sport);
					console.log(click_marketid);
		if(!choose[click_fi]) choose[click_fi] = [];
		choose[click_fi].push(click_marketid);
		console.log(choose);
		cart(wtl, seq);
		
		//게임 disable처리
		game_disable(seq, '+');
		
	}else{//체크 되있는것 클릭시
		choose[check_fi].remove(click_marketid);
		noBett(wtl, seq);		
	}	
	chkCnt();
}

function game_disable_proc(flag, click_fi, check_kind='', check_sort='', not_check_kind='', not_check_sort=''){
	var selector;
    // 조건에 따른 셀렉터 생성
    if(not_check_kind){
        selector = 'div[data-fi="' + click_fi + '"]:not([data-kind="' + not_check_kind + '"])';
    } else {
        selector = 'div[data-fi="' + click_fi + '"][data-kind="' + check_kind + '"]';
    }

    if(not_check_sort){
        selector += ':not([data-sort="' + check_sort + '"])';
    } else if(check_sort) {
        selector += '[data-sort="' + check_sort + '"]';
    }

    //flag 값에 따른 액션 수행
    if (flag == '+') {
        $(selector).addClass('game_disable');
    } else if (flag == '-') {
        $(selector).removeClass('game_disable');
		//남아있는 체크된 값을 확인해서 재설정
		var seq;
		var click_fi_divs = $(`div[data-fi="${click_fi}"]`);
		click_fi_divs.each(function() {
			seq = $(this).attr('id').replace('tr_', '');
			if($(this).find('input[type="checkbox"]:checked').length > 0) {
				game_disable(seq, '+');
			}
		});
    }	
}

function game_disable(click_seq, flag){
	var clickedElement = document.getElementById(`tr_${click_seq}`);
	var click_fi = clickedElement.dataset.fi;
	var click_item = clickedElement.dataset.item;	
	var click_kind = clickedElement.dataset.kind;
	var click_sort = clickedElement.dataset.sort;
	
	//축구, 배구, 하키, 롤은 한경기만 선택됨
	if(click_item == '1' || click_item == '5' || click_item == '6') return;
	
	//전체적용 - 승무패, 핸디 조합x
	if(click_kind == '1' && click_sort == '1') game_disable_proc(flag, click_fi, '2'); //승무패 + 핸디x
	if(click_kind == '2') game_disable_proc(flag, click_fi, '1', '1'); //핸디 + 승무패x
	
	//전반 - 승무패, 핸디 조합x
	if(click_kind == '8' && click_sort == '2') game_disable_proc(flag, click_fi, '8', '3'); //전반승무패 + 전반핸디x 
	if(click_kind == '8' && click_sort == '3') game_disable_proc(flag, click_fi, '8', '2'); //전반핸디 + 전반승무패x 
	
	//전체적용 - 스페셜 승무패, 핸디 조합x
	if(click_kind == '9' && click_sort == '2') game_disable_proc(flag, click_fi, '9', '3'); //스페승무패 + 스페핸디x
	if(click_kind == '9' && click_sort == '3') game_disable_proc(flag, click_fi, '9', '2'); //스페핸디 + 스페승무패x
			
	//전체적용 - 스페셜과 다른게임 조합x
	if(click_kind == '9') game_disable_proc(flag, click_fi, '', '', '9');
	if(click_kind != '9') game_disable_proc(flag, click_fi, '9');
	
	//야구
	if(click_item == '2'){	
		/*
		//핸디, 언오버 조합x
		if(click_kind == '2') game_disable_proc(flag, click_fi, '3'); //핸디 + 언오버x
		if(click_kind == '3') game_disable_proc(flag, click_fi, '2'); //언오버 + 핸디x	
		*/		
	}
	
	//농구
	if(click_item == '3'){
		//전반과 다른게임 조합x	
		if(click_kind == '8') game_disable_proc(flag, click_fi, '', '', '8'); //핸디 + 언오버x
		if(click_kind != '8') game_disable_proc(flag, click_fi, '8');	

		//첫7점과 1Q 언오버만 조합되게
		if(click_kind == '9' && click_sort == '7'){			
			game_disable_proc(flag, click_fi, '9', '2' ,'', '');
            game_disable_proc(flag, click_fi, '9', '3' ,'', '');
			game_disable_proc(flag, click_fi, '9', '5' ,'', '');
			game_disable_proc(flag, click_fi, '9', '6' ,'', '');
		    game_disable_proc(flag, click_fi, '9', '8' ,'', '');
		}
		
		//첫2점슛, 첫3점슛, 첫자유투와 1Q 언오버만 조합되게
		if(click_kind == '9' && (click_sort == '5' || click_sort == '6' || click_sort == '8' ) ){
			game_disable_proc(flag, click_fi, '9', '2' ,'', '');
			game_disable_proc(flag, click_fi, '9', '3' ,'', '');
			game_disable_proc(flag, click_fi, '9', '7' ,'', '');
		}
		
		//농구 스페핸디는 언오버만 조합
		if(click_kind == '9' && click_sort == '3'){
			game_disable_proc(flag, click_fi, '9', '5');
			game_disable_proc(flag, click_fi, '9', '6');
			game_disable_proc(flag, click_fi, '9', '7');
			game_disable_proc(flag, click_fi, '9', '8');
		}
	}
	
	//하키
	if(click_item == '6'){
		/*
		if(click_kind == '2') game_disable_proc(flag, click_fi, '3'); //핸디 + 언오버x
		if(click_kind == '3') game_disable_proc(flag, click_fi, '2'); //언오버 + 핸디x
		if(click_kind == '9' && click_sort == '3') game_disable_proc(flag, click_fi, '9', '4'); //s핸디 + s언오버x
		if(click_kind == '9' && click_sort == '4') game_disable_proc(flag, click_fi, '9', '3'); //s언오버 + s핸디x	
		*/
	}	
}

function Account(op, divd, wtl='', seq='') //[ ]정리
{	
	var fn = document.frm;
	var price = parseInt(notComma(document.getElementById('price').value));
	var div = fn.divd2.value;
	var sdiv = '';
	
	if(!div || div <= 0) div = 1;
	if(!divd || divd <= 0) divd = 1;
		
	if(op == '+') sdiv = div * divd;
	else if(op == '-') sdiv = div / divd;
	
	if(sdiv < 0 ) sdiv = 0.00;
        sdiv2 = sdiv
	if(div!=1){
		sdiv = (Math.floor(sdiv * 100)) / 100;
		sdiv = parseFloat(sdiv).toFixed(2);
	}
	
	if(sdiv == '0.99'){
		sdiv = '1.00';
		sdiv2 = 1;
	}
	
	fn.divd.value = sdiv;
	fn.divd2.value = sdiv2;
	fn.eprice.value = isComma(parseInt(sdiv * price));
	//document.getElementById('divd').innerHTML = sdiv;
	//document.getElementById('eprice').innerHTML = isComma(sdiv * price);
	
	if(max_rate < sdiv){
		alert('최대 베팅가능배당은 ' + max_rate + '배 미만입니다.'); 
		noBett(wtl, seq);
		return;
	}	
}

function Account2(val)//[ ]정리
{
	var fn = document.frm;
//	if(event.keyCode>40 || event.keyCode<33)
//	{
		if(!val) val = 0;
		document.getElementById('price').value = isComma(notComma(val));
		var price = parseInt(notComma(document.getElementById('price').value));
		var div = document.getElementById('divd').value;
		if(!price) price = 0;

		//document.getElementById('eprice').innerHTML = isComma(div * price);
		fn.eprice.value = isComma(parseInt(div * price));
//	}
}

function chkCnt(){
	var obj = document.getElementsByClassName("bet_chk");
	var cnt = 0;
	for(var i=0; i<obj.length; i++){
		if(obj[i].checked == true){
			cnt++;
		}
	}
	document.getElementById("bettcnt").innerHTML = cnt;
}

function AllDelete(){
	var check_box = document.getElementsByClassName('bet_chk');
	for(var i=0; i < check_box.length; i++ ){
		if(check_box[i].checked){
			noBett(check_box[i].id.split('_')[0], check_box[i].id.split('_')[1]);
		}
	}
	document.getElementById('chkd').innerHTML = '';//카트 완전 비우기
}

function autoComma(input)//[ ]정리
{
	var val = input.value;

	if(!val) val = 0;
	input.value = isComma(notComma(val));
}

function maxBet(maxb,maxPrice){
	var fn = document.frm;
	var price = 1000;
	var bettcnt = document.getElementById('bettcnt').value;
	var div = fn.divd2.value;
	var sdiv = "";
	var dp = 1;

	if(document.getElementById("bettcnt").innerHTML <= 0){
		alert("1폴더 이상입니다.");
		return;
	}else{
		for(i = 1; i < 99999999; i++){
			price = price + 1;
			if( (price * div) > max_point || price > mb_point || price > maxPrice || price > maxb){
				sdiv = price - 1;
				break;
			}
		}

		document.getElementById('price').value = isComma(parseInt(sdiv));
		fn.eprice.value = isComma(price_floor(div * sdiv));

	}
}

function price_floor(price){		
	price = price + 0.0000001;
	var newStr;
	var str = price.toString();	
	if (str.indexOf('.') !== -1) {
		newStr = str.substring(0, str.indexOf('.'));
	} else {
		newStr = str;
	}	
	return newStr;	
}

function resetCoin(){//[ ]정리
	var fn = document.frm;
	fn.price.value = '';	
	fn.eprice.value = 0;
}

function selChk(val) {//[ ]정리
  var fn = document.frm;
  var price = Number(notComma(fn.price.value));
  var div = fn.divd.value;

  price = price + Number(val);

  fn.price.value = isComma(price);
  fn.eprice.value = isComma(parseInt(div * price));
}

function fnMoneyType(v) {//[ ]정리
	v = v.toString();
	if (v.length > 3) {
		var mod = v.length % 3;
		var retval = (mod > 0 ? (v.substring(0,mod)) : "");
		for (i=0 ; i < Math.floor(v.length / 3); i++) {
			if ((mod == 0) && (i == 0)) {
				retval += v.substring(mod+ 3 * i, mod + 3 * i + 3);
			} else {
				retval+= "," + v.substring(mod + 3 * i, mod + 3 * i + 3);
			}
		}
		return retval;
	} else {
		return v;
	}
}

function endgame(seq){	
	document.getElementById("tw_"+seq).className = "bet_div not_click";	
	document.getElementById("tw_"+seq).onclick="";
	
	document.getElementById("tt_"+seq).className = "game_tie bet_div not_click";	
	document.getElementById("tt_"+seq).onclick="";
	
	document.getElementById("tl_"+seq).className = "bet_div not_click";	
	document.getElementById("tl_"+seq).onclick="";		
}

function odds_checking(){
	var chk_rst;
	$.ajax({
		type:'POST',
		cache : false, 
		async : false,
		url: './odds_check.php',         
		data : $("form[name=frm]").serialize(),
		dataType:'json',
		success: function(r){
			chk_rst = r.rst;
			if(chk_rst == 'change'){
				for(var i=0; i < r.data.length; i++){
					var chg_odds, div_add;						
					var seq = r.data[i]['seq'];
					var win = r.data[i]['win'];
					var tie = r.data[i]['tie'];
					var lost = r.data[i]['lost'];	
					var chg_team_odds = win +'|' + tie +'|' + lost;
					
					var cart_wtl = $('#d_'+seq+' .CartTd3').data('type');
					var cart_odds = $('#d_'+seq+' .CartTd3 .betSel').text();
									
					if(tie == '') tie = 'VS';
					
					var win_li = tie_li = lost_li = '';	
					if(cart_wtl == 'w'){						   
						chg_odds = win;							
						win_li = "class='betSel'";
					}else if(cart_wtl == 't'){
					   chg_odds = tie;						  
					   tie_li = "class='betSel'";						   
					}else if(cart_wtl == 'l'){						   
					   chg_odds = lost;						 
					   lost_li = "class='betSel'";						   
					}
					
					//배당 재계산
					Account('-', cart_odds);
					Account('+', chg_odds);
					
					//카트 업데이트
					$('#d_' + seq + ' .CartTd3 li').css({'text-decoration':'line-through','color':'red'});					   
					div_add  = '<ul><li ' + win_li + ' >' + win + '</li>';
					div_add += '<li ' + tie_li + ' >' + tie + '</li>';
					div_add += '<li ' + lost_li + ' >' + lost + '</li></ul>';						   
					$('#d_' + seq + ' .CartTd3').append(div_add);
					
					//베팅판에 배당 업데이트															   
					$('#tw_' + seq + ' .odds').html(win);
					$('#w_' + seq).val(win);
					$('#tt_' + seq + ' .odds').html(tie);
					$('#t_' + seq).val(tie);
					$('#tl_' + seq + ' .odds').html(lost);
					$('#l_' + seq).val(lost);
					$('#cc_' + seq).val(chg_team_odds);
					
				}			
			}   
		},
		error : function(xhr, status, error) {
			console.log("에러발생");
			console.log("code:"+xhr.status+"\n"+"message:"+xhr.responseText+"\n"+"error:"+error);
		}                   
	});	
	return chk_rst;	
}

var timerId;
var proc_t_id;
_bet_auto = {
	sdata : [],
	slp : 0,
	nowTime : 0,
	timeset : 5000,
	start : function(str, slp){
		this.sdata = str;
		this.slp = slp;

		//타이머
		var srv_time = this.srvTime();
		this.nowTime = Math.floor(new Date(srv_time).getTime() / 1000);
		
		if(typeof(timerId) == "number") clearInterval(timerId);
		timerId = setInterval("_bet_auto.timer()", 1000);
		
		_bet_auto.proc(); //마감처리		
	},
	proc : function(){
		var seq;
		for(var k in this.sdata) {
			seq = this.sdata[k].seq;
			if (document.getElementById("timechk_"+seq).value - this.slp <= this.nowTime){	
				endgame(seq);
			}
		}		
		if(typeof(proc_t_id) == "number") clearInterval(proc_t_id);
		proc_t_id = setTimeout("_bet_auto.proc()", this.timeset);
	},
	timer : function(){
		this.nowTime += 1;
	},
	srvTime : function(){
		if (window.XMLHttpRequest) {//분기하지 않으면 IE에서만 작동된다.
			xmlHttp = new XMLHttpRequest(); // IE 7.0 이상, 크롬, 파이어폭스 등
			xmlHttp.open('HEAD', window.location.href.toString(), false);
			xmlHttp.setRequestHeader("Content-Type", "text/html");
			xmlHttp.send('');
			return xmlHttp.getResponseHeader("Date");
		}else if (window.ActiveXObject) {
			xmlHttp = new ActiveXObject('Msxml2.XMLHTTP');
			xmlHttp.open('HEAD', window.location.href.toString(), false);
			xmlHttp.setRequestHeader("Content-Type", "text/html");
			xmlHttp.send('');
			return xmlHttp.getResponseHeader("Date");
		}
	}
}