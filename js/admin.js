'use strict';
dotclear.ready(() => {
    // user image
    $('#freelancer_user_image_selector').on('click', function (e) {
        window.open(
            'index.php?process=Media&plugin_id=admin.blog.theme&popup=1&select=1',
            'dc_popup',
            'alwaysRaised=yes,dependent=yes,toolbar=yes,height=500,width=760,menubar=no,resizable=yes,scrollbars=yes,status=no',
        );
        e.preventDefault();
        return false;
    });

    $('#freelancer_user_image_reset').on('click', function (e) {
        const url = `${$('input[name="theme-url"]').val()}/img/home.png`;
        $('#freelancer_user_image').val(url);
        $('#freelancer_user_image_src').attr('src', url);
    });

    $('#freelancer_user_image').on('change', function (e) {
        const url = `${$('input[name="theme-url"]').val()}/img/home.png`;
        if ($('#freelancer_user_image').val() == url) {
            $('#freelancer_user_image_src').attr('src', url);
        } else if ($('#freelancer_user_image').val() == '') {
            return;
        } else {
            const src = $('#freelancer_user_image').val();
            $('#freelancer_user_image_src').attr('src', src);
        }
    });
});