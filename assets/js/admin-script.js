
if (document.querySelectorAll('.notice').length > 0) {
    document.querySelectorAll('.notice').forEach(function(notice) {
        if ( notice.innerHTML.trim().indexOf('sendmunk_clear_notice') != -1 ) {
            notice.remove();
        }else {
            var classNames = ['hidden', 'hide-if-js'];
            var isContained = classNames.some(function(className) {
                return notice.classList.contains(className)
            });

            if ( !isContained ) {
                notice.style.display = 'block';
            }
        }
    });
}

jQuery(document).ready(function($) {
	$('#izzycart_welcome_widget-hide').remove();
	// $("label[for='izzycart_welcome_widget-hide']").prop('disabled', 'disabled');
	$("label[for='izzycart_welcome_widget-hide']").remove();
});
