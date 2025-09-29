<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
require_once __DIR__.'/dbConfig.php';

class USER {
    private $conn;
    private $baseUrl;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->dbConnection();
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : $this->guessBaseUrl();
    }

    private function guessBaseUrl(){
        $schema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $schema.'://'.$host.'/Car-Rental-Portal/carrental';
    }

    public function register($fullname,$email,$password,$mobile){
        $st = $this->conn->prepare("SELECT id FROM tblusers WHERE EmailId=? LIMIT 1");
        $st->execute([$email]);
        $user = $st->fetch(PDO::FETCH_ASSOC);
        if($user){
            throw new Exception("This email is already registered");
        }

        $token = bin2hex(random_bytes(16));
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $in = $this->conn->prepare("INSERT INTO tblusers(FullName, EmailId, Password, ContactNo, token, verifed) VALUES(?,?,?,?,?,0)");
        $in->execute([$fullname, $email, $hash, $mobile, $token]);

        $verifyLink = $this->baseUrl."/auth/activate.php?token=".urlencode($token)."&email=".urlencode($email);
        $message = '
            <div style="font-family: Arial; font-size: 14px;">
                <h2>Verify Your Email</h2>
                <p>Hi '.$fullname.',</p>
                <p>Click the button below to verify your account:</p>
                <p><a href="'.htmlspecialchars($verifyLink).'" target="_blank" style="background:#007bff;color:#fff;padding:10px 18px;text-decoration:none;">Verify My Account</a></p>
                <p>If the button does not work, copy this link: <a href="'.htmlspecialchars($verifyLink).'" target="_blank">'.htmlspecialchars($verifyLink).'</a></p>
            </div>
        ';

        $this->sendMail($email, $message, "Verify Your Email");
    }

    public function verify($email, $token){
        $st = $this->conn->prepare("SELECT * FROM tblusers WHERE EmailId=? LIMIT 1");
        $st->execute([$email]);
        $user = $st->fetch(PDO::FETCH_ASSOC);
        if(!$user) throw new Exception("Account Not Found!");
        if((int)$user['verifed'] === 1) return true;
        if(!hash_equals($user['token'] ?? '', $token ?? '')) throw new Exception("Invalid Token");

        $up = $this->conn->prepare("UPDATE tblusers SET verifed=1, token=NULL WHERE id=?");
        $up->execute([$user['id']]);
        return true;
    }

    public function login($email, $password){
        $st = $this->conn->prepare("SELECT * FROM tblusers WHERE EmailId = ? LIMIT 1");
        $st->execute([$email]);
        $user = $st->fetch(PDO::FETCH_ASSOC);

        if (!$user) throw new Exception("Invalid Email or Password");
        if (!password_verify($password, $user['Password'])) throw new Exception("Invalid  Password");
        if ((int)$user['verifed'] !== 1) throw new Exception("Your Email is not verified. Please verify your email first.");

        // Session set
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['EmailId'];
        $_SESSION['user_email'] = $user['EmailId'];
        $_SESSION['fname'] = $user['FullName'];

        return true;
    }

    public function sendMail($email, $message, $subject){
        require_once __DIR__.'/mailer/PHPMailer.php';
        require_once __DIR__.'/mailer/SMTP.php';
        require_once __DIR__.'/mailer/Exception.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rayhan259606@gmail.com'; 
        $mail->Password = 'asuiknjtqmukdtcr'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('rayhan259606@gmail.com','car-rent');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);

        if(!$mail->send()) throw new Exception("Mail send failed: " . $mail->ErrorInfo);
        return true;
    }
}
?>
