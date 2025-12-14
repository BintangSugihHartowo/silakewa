<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Lupa Sandi - Desa Wakanda</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <div class="split">
    <div class="col-left">
      <div class="form-card">
        <div class="h1">Kamu Lupa Sandi</div>
        <div class="lead">Harap masukan nomor telpon anda<br> dengan benar</div>

        <form id="forgotForm">
          <div class="field">
            <label>No Telpon</label>
            <input class="input" type="text" placeholder="No telpon" name="phone" />
          </div>

          <button class="btn" type="submit">Kirim</button>
        </form>
      </div>
    </div>

    <div class="col-right">
      <img class="hero-img" src="assets/img/kantordesa.jpg" alt="gambar desa wakanda">
    </div>
  </div>

<script>
  document.getElementById('forgotForm').addEventListener('submit', function(e){
    e.preventDefault();
    alert('Kirim OTP — nanti sambungkan ke endpoint forgot password.');
  });
</script>
</body>
</html>
