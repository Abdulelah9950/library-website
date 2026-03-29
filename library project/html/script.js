function scrollFooter(scrollY, heightFooter) {
    console.log(scrollY);
    console.log(heightFooter);

    if (scrollY >= heightFooter) {
        $('footer').css({
            'bottom': '0px'
        });
    } else {
        $('footer').css({
            'bottom': '-' + heightFooter + 'px'
        });
    }
}

$(window).on('load', function () {
    var windowHeight = $(window).height(),
        footerHeight = $('footer').height(),
        heightDocument = windowHeight + $('.content').height() + footerHeight - 20;

    // Set the height of the scroll-animate elements
    $('#scroll-animate, #scroll-animate-main').css({
        'height': heightDocument + 'px'
    });

    // Set the height of the header
    $('header').css({
        'height': windowHeight + 'px',
        'line-height': windowHeight + 'px'
    });

    // Set the margin-top of the wrapper-parallax
    $('.wrapper-parallax').css({
        'margin-top': windowHeight + 'px'
    });

    // Initial footer position
    scrollFooter(window.scrollY, footerHeight);

    // On scroll event
    window.onscroll = function () {
        var scroll = window.scrollY;

        $('#scroll-animate-main').css({
            'top': '-' + scroll + 'px'
        });

        $('header').css({
            'background-position-y': 50 - (scroll * 100 / heightDocument) + '%'
        });

        scrollFooter(scroll, footerHeight);
    };
});
$(document).ready(function () {
    $('#admin-btn').click(function () {
        $('#admin-login').slideDown();
    });

    $('#guest-btn').click(function () {
        
    });

    $('#login-form').submit(function (event) {
        event.preventDefault();
        var username = $('#username').val();
        var password = $('#password').val();
        
        if (username === 'admin' && password === 'password') {
            alert('Login Successful!');
        } else {
            alert('Invalid Credentials');
        }
    });
});
