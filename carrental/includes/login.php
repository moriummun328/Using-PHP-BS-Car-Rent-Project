<?php
session_start();
/*require_once 'config/class.user.php';*/
require_once __DIR__.'/../config/class.user.php';
$user = new USER();

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        $user->login($email, $password);
      $_SESSION['login'] = $email;
      $_SESSION['user_name'] = $_SESSION['user_name'] ?? $email;
        echo "<script>alert('Login successful'); window.location='index.php';</script>";
        exit;
    } catch (Exception $e){
        echo "<script>alert('".$e->getMessage()."'); window.location='index.php?loginerror=1';</script>";
        exit;
    }
}
?>





<!-- login modals -->
<div class="modal fade" id="loginform">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h3 class="modal-title">Login</h3>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="login_wrap">
            <div class="col-md-12 col-sm-6">
              <form method="post">
                <div class="form-group">
                  <input type="email" class="form-control" name="email" placeholder="Email address*" required>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control" name="password" placeholder="Password*" required>
                </div>
                <div class="form-group">
                  <input type="submit" name="login" value="Login" class="btn btn-block btn-primary">
                </div>
              </form>
              <p class="text-center"><a href="#signupform" data-toggle="modal" data-dismiss="modal">Don't have an account? Signup Here</a></p>
              <p class="text-center"><a href="#forgotpassword" data-toggle="modal" data-dismiss="modal">Forgot Password?</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
