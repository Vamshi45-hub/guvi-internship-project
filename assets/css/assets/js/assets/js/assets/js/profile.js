$(document).ready(function () {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    $.ajax({
        type: 'GET',
        url: 'php/profile.php',
        headers: { 'Authorization': token },
        dataType: 'json',
        success: function (res) {
            if (res.status === 'success') {
                $('#email').val(res.data.email);
                $('#age').val(res.data.age);
                $('#dob').val(res.data.dob);
                $('#contact').val(res.data.contact);
            } else {
                localStorage.removeItem('token');
                window.location.href = 'login.html';
            }
        }
    });

    $('#profileForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'php/profile.php',
            headers: { 'Authorization': token },
            data: JSON.stringify({
                age: $('#age').val(),
                dob: $('#dob').val(),
                contact: $('#contact').val()
            }),
            contentType: 'application/json',
            dataType: 'json',
            success: function (res) {
                alert(res.message);
            }
        });
    });

    $('#logoutBtn').on('click', function () {
        localStorage.removeItem('token');
        window.location.href = 'login.html';
    });
});

