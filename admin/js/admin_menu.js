$(document).ready(function() {

	$('.nav_header > .menu_item').on('mouseenter', function() {	
		var tabId = $(this).attr('data-tab');			
		$('.follow_menu').removeClass('active');
		$('#'+tabId).addClass('active');
		$(this).removeClass('active');
		$(this).addClass('active');		
	});	

	$('.nav_header > .menu_item').on('mouseleave', function() {	
		$(this).removeClass('active');
	});	

});

$(function(){

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_blue').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_league.admin__modal').css('display', 'block');		
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-default.ant-btn-sm.content_button.green').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'none');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_add_partner.bu1').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'none');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_add_partner.bu2').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'none');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_add_partner.bu3').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'block');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_manage.bu1').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'none');		
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_manage.bu2').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_partner_statistics.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_fee_rate.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_authority.admin__modal').css('display', 'block');			
	});
	
    $('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_green').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_prematch_add_game.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_prematch_inplay.admin__modal').css('display', 'none');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_blue.bnt_more').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_prematch_add_game.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_prematch_inplay.admin__modal').css('display', 'block');
	});

	 $('.ant-btn.css-1x5bhkn.ant-btn-default.filter_area_btn_default').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'none');
	});	

	$('.modal_member_trigger').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'block');
	});

	$('.ant-modal-content > button').on("click", function(e){
		$('.ant-modal-root').css('display', 'none');
	});

	$('.ant-btn.css-1x5bhkn.ant-btn-primary.ant-btn-sm.btn_expand').on("click", function(e){		
		$(this).find('.all_text').text($(this).find('.all_text').text() == "전체 펼치기" ? "전체 닫기" : "전체 펼치기");
		$('.anticon.anticon-arrow-down').toggleClass('active');		
		$('.expand_bet_box').toggle();
	});

});



