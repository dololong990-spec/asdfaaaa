$(document).ready(function() {

	$('.bt_all_1').click(function(){		
		var b_txt = $(this).text();			
		if(b_txt.indexOf('모두보기') != -1) {
			$(this).text("+\u00a0\u00a0\u00a0\간편보기"); 
			$('.game_list_wrap > .bt_all_1_tab').show();			
		} else {
			$(this).text("+\u00a0\u00a0\u00a0\모두보기"); 
			$('.game_list_wrap > .bt_all_1_tab').hide();
			
		}
	});
	
	$('.bt_all_2').click(function(){		
		var b_txt = $(this).text();			
		if(b_txt.indexOf('모두보기') != -1) {
			$(this).text("+\u00a0\u00a0\u00a0\간편보기"); 
			$('.game_list_wrap > .bt_all_2_tab').show();			
		} else {
			$(this).text("+\u00a0\u00a0\u00a0\모두보기"); 
			$('.game_list_wrap > .bt_all_2_tab').hide();
			
		}
	});

	$('.bt_all_3').click(function(){		
		var b_txt = $(this).text();			
		if(b_txt.indexOf('모두보기') != -1) {
			$(this).text("+\u00a0\u00a0\u00a0\간편보기"); 
			$('.game_list_wrap > .bt_all_3_tab').show();			
		} else {
			$(this).text("+\u00a0\u00a0\u00a0\모두보기"); 
			$('.game_list_wrap > .bt_all_3_tab').hide();
			
		}
	});

	$('.bt_all_4').click(function(){		
		var b_txt = $(this).text();			
		if(b_txt.indexOf('모두보기') != -1) {
			$(this).text("+\u00a0\u00a0\u00a0\간편보기"); 
			$('.game_list_wrap > .bt_all_4_tab').show();			
		} else {
			$(this).text("+\u00a0\u00a0\u00a0\모두보기"); 
			$('.game_list_wrap > .bt_all_4_tab').hide();
			
		}
	});

});

$(function(){
    
    var swiper = new Swiper('.caSwiper', {     
		loop: false,
		spaceBetween: 10,
		centeredSlides: true,
		navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
		},
		pagination: {
			el: ".swiper-pagination",
			type: "fraction",
		 },
		autoplay: {
          delay: 2500,
          disableOnInteraction: true,
        },
    });

});