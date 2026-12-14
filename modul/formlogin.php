<title>Login Pakar - SipakarAyam</title>
<link rel="stylesheet" href="aset/login/css/style.css">
<script type="text/javascript">
function Blank_TextField_Validator()
{
  if (text_form.username.value == "")
  {
    alert("Isi dulu username !");
    text_form.username.focus();
    return (false);
  }
  if (text_form.password.value == "")
  {
    alert("Isi dulu password !");
    text_form.password.focus();
    return (false);
  }
  return (true);
}
</script>
<div class="sp-login-stage">
  <div class="ayaem">
    <div class="hand"></div>
    <div class="hand hand-r"></div>
    <div class="arms">
      <div class="arm"></div>
      <div class="arm arm-r"></div>
    </div>
  </div>
  <div class="formku">
    <div class="info">
      <h4><i class="fa fa-stethoscope"></i> Login Pakar</h4>
      <p>Masuk untuk mengelola data penyakit, gejala &amp; pengetahuan</p>
    </div>
    <form class="login-form" action="login.php" method="post" name="text_form" onsubmit="return Blank_TextField_Validator()">
      <input type="text" name="username" id="username" placeholder="&#xf007;  Username" style="font-family: 'Plus Jakarta Sans', Arial, FontAwesome;" />
      <input type="password" name="password" id="password" placeholder="&#xf023;  Password" style="font-family: 'Plus Jakarta Sans', Arial, FontAwesome;" />
      <input type="submit" name="submit" id="submitku" value="Masuk" />
    </form>
  </div>
</div>
<script>
$('input[type="password"]').on('focus', function () {
  $('.ayaem, .ayaem *').addClass('password');
}).on('focusout', function () {
  $('.ayaem, .ayaem *').removeClass('password');
});
</script>
<script>
var d = document.getElementById("pakarayam");
d.className += " sidebar-collapse";
</script>
