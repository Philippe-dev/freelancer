'use strict';
dotclear.ready(() => {
    // user image
    $('#user_image_selector').on('click', function (e) {
        window.open(
            'index.php?process=Media&plugin_id=admin.blog.theme&popup=1&select=1',
            'dc_popup',
            'alwaysRaised=yes,dependent=yes,toolbar=yes,height=500,width=760,menubar=no,resizable=yes,scrollbars=yes,status=no',
        );
        e.preventDefault();
        return false;
    });

    $('#user_image_reset').on('click', function (e) {
        const url = `${$('input[name="theme-url"]').val()}/img/home.png`;
        $('#user_image').val(url);
        $('#user_image_src').attr('src', url);
    });

    $('#user_image').on('change', function (e) {
        const url = `${$('input[name="theme-url"]').val()}/img/home.png`;
        if ($('#user_image').val() == url) {
            $('#user_image_src').attr('src', url);
        } else if ($('#user_image').val() == '') {
            return;
        } else {
            const src = $('#user_image').val();
            $('#user_image_src').attr('src', src);
        }
    });
});