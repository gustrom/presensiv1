<?php
require_once'../../sw-library/sw-config.php';
require_once'../../sw-library/sw-function.php';
require_once'../../module/oauth/user.php';
require_once'../../sw-library/csrf.php';
require_once'../../sw-library/PHPMailer/PHPMailerAutoload.php';
$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];
$ip 		         = $_SERVER['REMOTE_ADDR'];
$time_online     = time();

switch (@$_GET['action']){

  case 'update':
  $error = array();
    if (empty($_POST['email'])) {
      $error[] = 'Email tidak boleh kosong';
    } else {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
          $error[] = "Email yang Anda masukan tidak valid"; 
        }else{
          $email = htmlentities(strip_tags($_POST['email']));
        }
    }

    if (empty($_POST['password_lama'])) {
      $error[] = 'Password lama tidak boleh kosong';
    } else {
      $password_lama = htmlentities(strip_tags($_POST['password_lama']));
      //$password_lama = password_hash($password_lama,PASSWORD_DEFAULT);
    }

    if (empty($_POST['password_baru'])) {
      $error[] = 'Password baru tidak boleh kosong';
    } else {
      $password_baru = htmlentities(strip_tags($_POST['password_baru']));
      $password_baru = password_hash($password_baru,PASSWORD_DEFAULT);
    }
  
      
    if (empty($error)) {
      if(password_verify($password_lama,$data_user['password'])) {

        // Konfigurasi SMTP
	      if($gmail_active =='Y'){
	        $mail = new PHPMailer;
	        $mail->isSMTP();
	        $mail->Host = $gmail_host;
	        $mail->Username = $gmail_username; // Email Pengirim
	        $mail->Password = $gmail_password; // Isikan dengan Password email pengirim
	        $mail->Port = $gmail_port;
	        $mail->SMTPAuth = true;
	        $mail->SMTPSecure = 'ssl';
	        $mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging

	        $mail->setFrom($gmail_username, $site_name);  //Email Pengirim
	        $mail->addAddress($row_user['email'], $row_user['nama_lengkap']); // Email Penerima

	        $mail->isHTML(true); // Aktifkan jika isi emailnya berupa html
	        // Subjek email
	        $mail->Subject = 'Resset password Baru | '.$site_name.'';

	        $mailContent = '<h1>'.$site_name.'</h1><br>
	            <h3>Halo, '.$data_user['nama_lengkap'].'</h3><br>
	            <p>BAru saja Anda menggubah password baru,<br>
	            Email : '.$data_user['email'].'
	            <b>Password Baru Anda : '.$password_baru.'</b><br>
	            IP : '.$ip.'<br>Browser : '.$browser.'<br><br><br><br>
	            Harap simpan baik-baik akun Anda.<br><br>
	            Hormat Kami,<br>'.$site_name.'<br>Email otomatis, Mohon tidak membalas email ini</p>';
	        $mail->Body = $mailContent;
	        //$mail->AddEmbeddedImage(''.$site_name.'', '../../../sw-content/'.$site_logo.''); //Logo 
	      }

        $update="UPDATE user SET email='$email',
                password='$password_baru' WHERE user_id='$data_user[user_id]'"; 
        if($connection->query($update) === false) { 
            die($connection->error.__LINE__); 
            echo'Data tidak berhasil disimpan!';
        } else{
            echo'success';
            if($gmail_active =='Y'){
              if($mail->send()){
                //echo 'Pesan telah terkirim';
              }else{
                echo 'Mailer Error: Send email hanya bekerja saat online' . $mail->ErrorInfo;
              }
            }
        }
    }else{
      echo'Password lama yang Anda masukkan tidak sesuai!';
    }
  }else{
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
    }

break;
}