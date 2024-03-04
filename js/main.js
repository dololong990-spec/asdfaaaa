$(document).ready(function() {

	$('.game-nav > li').on('mouseenter', function() {	
		var tabId = $(this).attr('data-tab');		
		$(this).find('img').attr('src', $(this).find('img').attr('src').replace('_off.png', '_on.png'));
		$('.drop-box').removeClass('active');
		$('#'+tabId).addClass('active');
		$('.game-nav > li').removeClass('active');
		$(this).addClass('active');
		
	});	

	$('.game-nav > li').on('mouseleave', function() {	
		$(this).find('img').attr('src', $(this).find('img').attr('src').replace('_on.png', '_off.png'));
	});	

	$('.drop-box').on('mouseenter', function() {			
		var tabId = $('.game-nav > li.active');
		$(tabId).find('img').attr('src', $(tabId).find('img').attr('src').replace('_off.png', '_on.png'));
	});	

	$('.drop-box').on('mouseleave', function() {			
		var activeTabId = $('game-nav > li.active').attr('data-tab');
		var tabId = $('.game-nav > li.active');
		$(tabId).find('img').attr('src', $(tabId).find('img').attr('src').replace('_on.png', '_off.png'));
		$('.drop-box').removeClass('active');
		$('#'+activeTabId).addClass('active');
	});

});

$(function(){
    
    var swiper = new Swiper('.thumbs-swiper', {     
		loop: false,
		spaceBetween: 10,
		slidesPerView: 4,
		freeMode: true,
		watchSlidesProgress: true,
    });

	var swiper = new Swiper('.mySwiper', {
		loop: false,
		spaceBetween: 10,
		navigation: {
		nextEl: ".swiper-button-next",
		prevEl: ".swiper-button-prev",
		},
		autoplay: {
          delay: 2500,
          disableOnInteraction: false,
        },
		thumbs: {
			swiper: swiper,
		},		
    });
		
  });


$(function(){

	var slotMenu = $(".game-tab > li");
	var slotImgMenu = $(".top-game-img-box");
	
	slotImgMenu.hide();
	
	slotMenu.on("click", function(e){
		var idx = slotMenu.index($(this));
		
		slotImgMenu.hide();
		slotImgMenu.eq(idx).show();
	
		slotMenu.find("img.on").removeClass("on").toggle();	
		$(this).find("img").addClass("on").toggle({to:"on"});
		
	}).on("mouseover", function(){
			$(this).click();
	});

	$.fn.toggle = function(opt){
		var base = {
			to : null,
			on : "_on.png",
			off : "_off.png"
		};

	$.extend(base, opt);

	this.each(function(){
		var el = $(this);

		if(!el.is("img")) return;

		var src = conv = el.attr("src");

		if( base.to ){
			if( base.to=="on" && (src.indexOf(base.on)<0) ) conv = src.replace(base.off,base.on);
			else if( base.to=="off" ) conv = src.replace(base.on,base.off);
		}else{
			conv = (src.indexOf(base.on) < 0) ? src.replace(base.off,base.on) : src.replace(base.on,base.off);
		}
		el.attr("src", conv);
		el.data("orgimg", conv);
	});
	return this;
};
slotMenu.eq(0).click();

});