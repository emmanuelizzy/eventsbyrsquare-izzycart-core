// ;(function($){
//     $('[id*="getStartedForm-"]').on('submit', function(evt){
//         console.log('sumitted');
//         evt.preventDefault();
//         var form = $(this),
//             form_mtid = form.attr('data-mtid'),
//             email = $('#get-started-email').val(),
//             button = $('#getStartedFormBtn'),
//             responseElement = $('#getStarted-rsp');

//         console.log(form_mtid); return;
//         //reset
//         responseElement.html('');
//         // No empty email please
//         if( email == '' ) {
//             responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-error-response" style="margin-top:10px;">Email Address is required</div>');
//             return;
//         }
//         $.ajax({
//             url: gsl10n.ajax_url,
//             method: "POST",
//             dataType: "JSON",
//             data: {
//                 action: 'get_started_form',
//                 nonce: gsl10n.nonce,
//                 email: email
//             },
//             beforeSend: function(xhr) {
//                 responseElement.html('');
//                 button.attr('disabled', true);
//             },
//             success: function(response) {
//                 if( response.status === 'success' ) {
//                     if ( response.redirect == 1 ) {
//                         form[0].reset();
//                         window.location.href = response.redirect_url;
//                     }
//                     if ( response.redirect == 0 ) {
//                         responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-success-response" style="margin-top:10px;">'+response.message+'</div>');
//                         button.attr('disabled', true);
//                     }
//                 }
//                 if( response.status === 'error' ) {
//                     responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-error-response" style="margin-top:10px;">'+response.message+'</div>');
//                     button.attr('disabled', false);
//                 }
//             }
//         });
//     });
// })(jQuery);


function GetStartedInput() {
    const self = this;

    this.data = {
        form: null,
        form_mtid: null,
        responseElement: null,
        emailField: null,
        button: null,
    }

    this.submitThisForm = function(formId, formMtid) {

        if (!formId ||  !formMtid) {
            console.error('Form Id or Form MtId not found');
            return;
        }

        this.data.form = jQuery(`#${formId}`);
        this.data.form_mtid = formMtid;
        this.data.responseElement = this.data.form.next(`#getStarted-rsp-${this.data.form_mtid}`);
        this.data.emailField = this.data.form.find(`#get-started-email-${this.data.form_mtid}`);
        this.data.button = this.data.form.find(`#getStartedFormBtn-${this.data.form_mtid}`);

        //reset
        this.data.responseElement.html('');
        // No empty email please
        if( this.data.emailField.val() == '' ) {
            this.data.responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-error-response" style="margin-top:10px;">Email Address is required</div>');
            return;
        }

        jQuery.ajax({
            url: gsl10n.ajax_url,
            method: "POST",
            dataType: "JSON",
            data: {
                action: 'get_started_form',
                nonce: gsl10n.nonce,
                email: self.data.emailField.val()
            },
            beforeSend: function(xhr) {
                self.data.responseElement.html('');
                self.data.button.attr('disabled', true);
            },
            success: function(response) {
                if( response.status === 'success' ) {
                    if ( response.redirect == 1 ) {
                        self.data.form[0].reset();
                        window.location.href = response.redirect_url;
                    }
                    if ( response.redirect == 0 ) {

                        self.data.responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-success-response" style="margin-top:10px;">'+response.message+'</div>');

                        self.data.button.attr('disabled', true);
                    }
                }
                if( response.status === 'error' ) {

                    self.data.responseElement.html('<div class="smunk-getstarted-response smunk-getstarted-error-response" style="margin-top:10px;">'+response.message+'</div>');

                    self.data.button.attr('disabled', false);
                }
            }
        });

        return true;
    }

    function _submit(formId, formMtid) {
        return self.submitThisForm(formId, formMtid);
    }

    return {
        submit: _submit
    }
}

window.getStartedInput = new GetStartedInput();


