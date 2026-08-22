$(document).ready(function () {
    if (localStorage.getItem('token')) window.location.href = 'profile.html';

    $('#registerForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'php/register.php',
            data: JSON.stringify({
                username: $('#username').val(),
                email: $('#email').val(),
                password: $('#password').val()
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    window.location.href = 'login.html';
                } else {
                    alert(res.message);
                }
            }
        });
    });
});

