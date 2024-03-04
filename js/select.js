$(document).ready(function() {

	$('.slot-select-container .select-container .select-box .select-item').on('mouseenter', function() {	
		$(this).find('img').attr('src', $(this).find('img').attr('src').replace('_off.png', '_on.png'));
	});

	$('.slot-select-container .select-container .select-box .select-item').on('mouseleave', function() {			
		if($(this).hasClass('active') === false) {		
			$(this).find('img').attr('src', $(this).find('img').attr('src').replace('_on.png', '_off.png'));
		}
	});

	$('.slot-select-container .select-container .more-btn').click(function(){		
		if($('.slot-select-container .select-container .select-box').css('max-height') == '285px') {
			$('.slot-select-container .select-container .select-box').css('max-height','2000px');
			$('.slot-select-container .select-container .select-box').addClass('open');
		} else {
			$('.slot-select-container .select-container .select-box').css('max-height','285px');
			$('.slot-select-container .select-container .select-box').removeClass('open');
		}
	})

	$('.slot-select-container .select-container .select-item').click(function(){	
		var m_img = $(this).find('img').attr('src');
		var m_txt = $(this).find('span').text();
		$('.slot-select-container .select-container .select-item.active').each(function(){
			$(this).find('img').attr('src', $(this).find('img').attr('src').replace('_on.png', '_off.png'));
		});
		$('.slot-select-container .select-container .select-item').removeClass('active');
		$(this).addClass('active');		
		$('.img_act').find('img').attr('src', m_img);
		$('p.title').text(m_txt);
	});

});
