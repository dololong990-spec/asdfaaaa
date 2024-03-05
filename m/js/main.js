$(document).ready(function() {

	$('.mobile .header-wrapper header .menu-img').click(function(){		
		$('.p-sidebar-left').show();
	});

	$('.close-img').click(function(){		
		$('.p-sidebar-left').hide();
	});

});

$(function(){
    
    var swiper = new Swiper('.m_swiper', {     
		loop: true,
		autoResize: true,
		spaceBetween: 10,
		pagination: {
			el: '.swiper-pagination',
			clickable: true,
		},
		autoplay: {
			delay: 2000,
			disableOnInteraction: false,
        },
    });

	var swiper = new Swiper('.c_swiper', {     
		loop: true,
		autoResize: true,
		spaceBetween: 10,
		slidesPerView: 2,
		autoplay: {
			delay: 3000,
			disableOnInteraction: false,
        },
    });

	var swiper = new Swiper('.s_swiper', {     
		loop: true,
		autoResize: true,
		spaceBetween: 10,	
		slidesPerView: 3,
		autoplay: {
			delay: 4000,
			disableOnInteraction: false,
        },
    });

	var swiper = new Swiper('.sl_swiper', {     
		loop: true,
		centeredSlides: true,
		slidesPerView: 'auto',
		effect: 'coverflow',
		initialSlide: 3,
		coverflowEffect: {
		rotate: 0,
		slideShadows: true,
		stretch: 70,
		},		
    });
		
});


$(function(){

	$('.welcome-container .auth-box button.login').click(function(){		
		$('.p-sidebar-left').hide();
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').show();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
		$('.p-betting').hide();	
	});

	$('.welcome-container .auth-box button.join').click(function(){		
		$('.p-sidebar-left').hide();
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').hide();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .join').show();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-betting').hide();	
	});

	$('.bottom-nav-container > .bottom-nav-item.login').click(function(){		
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').show();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-betting').hide();	
	});

	$('.bottom-nav-container > .bottom-nav-item.nologin').click(function(){		
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').hide();	
		$('.p-dialog-bottom .p-dialog .nologin').show();	
		$('.p-dialog-bottom .p-dialog .join').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-betting').hide();	
	});

	$('.bottom-nav-container > .bottom-nav-item.cash, .cash_deposit_btn').click(function(){
		$('.p-dialog-bottom').show();			
		$('.p-dialog-bottom .p-dialog .cash').show();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .excash').hide();
		$('.p-dialog-bottom .p-dialog .login').hide();
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
	});

	$('.bottom-nav-container > .bottom-nav-item.excash, .cash_withdraw_btn').click(function(){
		$('.p-dialog-bottom').show();			
		$('.p-dialog-bottom .p-dialog .cash').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .excash').show();
		$('.p-dialog-bottom .p-dialog .login').hide();
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
	});

	$('.p-speeddial-item.login').click(function(){		
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').show();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();	
		$('.p-betting').hide();	
	});

	$('.p-speeddial-item.nologin').click(function(){		
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').hide();	
		$('.p-dialog-bottom .p-dialog .nologin').show();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
		$('.p-betting').hide();	
	});

	$('.p-speeddial-item.join').click(function(){		
		$('.p-dialog-bottom').show();	
		$('.p-dialog-bottom .p-dialog .login').hide();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .join').show();
		$('.p-betting').hide();	
	});

	$('.bet-slip-btn').click(function(){			
		$('.p-dialog-bottom .p-dialog .login').hide();	
		$('.p-dialog-bottom .p-dialog .nologin').hide();
		$('.p-dialog-bottom .p-dialog .register').hide();
		$('.p-dialog-bottom .p-dialog .join').hide();
		$('.p-betting').show();	
	});

	$('.close-img').click(function(){		
		$('.p-dialog-bottom').hide();
	});

	$('.p-speeddial-direction-down').click(function(){		
		$(this).toggleClass('p-speeddial-opened');
	});

});

$(function(){

	$('.slot-game-box.pragmatic').click(function(){	
		$('.p-dialog-bottom.slot').show();	
		$('.p-dialog-content.pragmatic').show();		
	});

	$('.slot-game-modal .header-box .search-img').click(function(){	
		$('.slot-game-modal .game-search-box').toggleClass('on');			
	});

});