(function ($) {
    function currentType() {
        return $('#icore_testimonial_type').val() || 'quote';
    }

    function syncGroups() {
        var type = currentType();

        $('.icore-tm-group').each(function () {
            var types = ($(this).data('types') || '').toString().split(',');
            $(this).toggle(types.indexOf(type) !== -1);
        });

        syncSelectLabel();
    }

    function syncSelectLabel() {
        var $btn = $('#icore_testimonial_media_select');

        if (!$btn.length) {
            return;
        }

        $btn.text(currentType() === 'image' ? 'Select image' : 'Select audio or video');
    }

    function bindMediaPicker() {
        var frames = {};

        $('#icore_testimonial_media_select').on('click', function (event) {
            event.preventDefault();

            var isImage = currentType() === 'image';
            var key = isImage ? 'image' : 'av';

            if (frames[key]) {
                frames[key].open();
                return;
            }

            frames[key] = wp.media({
                title: isImage ? 'Select image' : 'Select audio or video',
                button: { text: 'Use this file' },
                library: { type: isImage ? ['image'] : ['audio', 'video'] },
                multiple: false,
            });

            frames[key].on('select', function () {
                var attachment = frames[key].state().get('selection').first().toJSON();
                $('#icore_testimonial_media_id').val(attachment.id);
                $('#icore_testimonial_media_label').text(attachment.filename + ' — ' + attachment.url);
                $('#icore_testimonial_media_clear').show();
            });

            frames[key].open();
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
