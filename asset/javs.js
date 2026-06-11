$(document).ready(function () {
  $('#loginForm').submit(function (e) {
    e.preventDefault(); // Hindari refresh halaman

    $.ajax({
      url: 'users/fungsi.php', // atau sesuaikan dengan posisi file sebenarnya
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (response) {
        console.log("AJAX Success", response);
        if (response.status === 'success') {
          window.location.href = response.redirect;
        } else {
          $('#loginAlert').text(response.message);
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", xhr.responseText);
        $('#loginAlert').text('Terjadi kesalahan. Silakan coba lagi.');
      }
    });
  });
});