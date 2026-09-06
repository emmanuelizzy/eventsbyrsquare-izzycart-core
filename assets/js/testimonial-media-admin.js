(function ($) {
    function syncGroups() {
        var type = $('#icore_testimonial_type').val() || 'quote';

        $('.icore-tm-group').each(function () {
            var types = ($(this).data('types') || '').toString().split(',');
            $(this).toggle(types.indexOf(type) !== -1);
        });
    }

    function bindMediaPicker() {
        var frame;

        $('#icore_testimonial_media_select').on('click', function (event) {
            event.preventDefault();

            if (frame) {
                frame.open();
                return;
            }

            frame = wp.media({
                title: 'Select audio or video',
                button: { text: 'Use this file' },
                library: { type: ['audio', 'video'] },
                multiple: false,
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#icore_testimonial_media_id').val(attachment.id);
                $('#icore_testimonial_media_label').text(attachment.filename + ' — ' + attachment.url);
                $('#icore_testimonial_media_clear').show();
            });

            frame.open();
        });

        $('#icore_testimonial_media_clear').on('click', function (event) {
            event.preventDefault();
            $('#icore_testimonial_media_id').val('');
            $('#icore_testimonial_media_label').text('No file selected');
            $(this).hide();
        });
    }

    $(function () {
        syncGroups();
        bindMediaPicker();
        $('#icore_testimonial_type').on('change', syncGroups);
    });
})(jQuery);
