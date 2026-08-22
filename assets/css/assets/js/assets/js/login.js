$(document).ready(function () {
    if (localStorage.getItem('token')) window.location.href = 'profile.html';

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'php/login.php',
            data: JSON.stringify({
                email: $('#email').val(),
                password: $('#password').val()
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    localStorage.setItem('token', res.token);
                    window.location.href = 'profile.html';
                } else {
                    alert(res.message);
                }
            }
        });
    });
});

