<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../login/user.php';

switch (@$_GET['action']){
case 'absen-in':
    $error = array();

    if (empty($_POST['qrcode'])) {
      $error[] = 'Qrcode tidak boleh kosong';
    } else {
      $qrcode = anti_injection($_POST['qrcode']);
    }

    if (empty($_POST['latitude'])) {
      $error[] = 'Lokasi tidak ditemukan, silahkan izinkan lokasi Anda';
    } else {
      $latitude = anti_injection($_POST['latitude']);
    }

  if (empty($error)) {

    $query_pegawai ="SELECT user_id,telp,nama_lengkap,lokasi_id FROM user WHERE qrcode='$qrcode'";
    $result_pegawai = $connection->query($query_pegawai);
    if ($result_pegawai->num_rows > 0){
        $data_pegawai     = $result_pegawai->fetch_assoc();
        $nomorwa        = $data_pegawai['telp'];

        $query_jam_kerja ="SELECT user_jam_kerja.user_jam_kerja_id,jam_kerja_master.jam_kerja_master_id,jam_kerja.jam_masuk,jam_kerja.jam_telat,jam_kerja.jam_pulang FROM user_jam_kerja
        LEFT JOIN jam_kerja_master ON user_jam_kerja.jam_kerja_master_id=jam_kerja_master.jam_kerja_master_id
        LEFT JOIN jam_kerja ON jam_kerja_master.jam_kerja_master_id=jam_kerja.jam_kerja_master_id
        WHERE user_jam_kerja.user_id='$data_pegawai[user_id]' AND hari='$hari_ini' AND user_jam_kerja.active='Y'";
        $result_jam_kerja = $connection->query($query_jam_kerja);
        
        if($result_jam_kerja->num_rows > 0){
          $data_jam_kerja = $result_jam_kerja->fetch_assoc();
          /** Status Masuk */
          if($data_jam_kerja['jam_telat'] > $time){
            $status_in ='Tepat Waktu';
          }else{
            $status_in ='Telat';
          }

        /** Cek Absensi Hari ini berdasarkan tanggal sekarang */
        $query_absen ="SELECT absen_id FROM absen WHERE tanggal='$date' AND user_id='$data_pegawai[user_id]'";
        $result_absen = $connection->query($query_absen);
        if(!$result_absen->num_rows > 0) {

            $isipesan  = 'Assalamualaikum wr wb<br>Bapak/ibu siswa "'.$data_pegawai['nama_lengkap'].'" telah masuk sekolah<br>Tanggal : '.tgl_ind($date).'<br>Jam : '.$time.'<br><br>Terimakasih';

            /** Jika belum ada makan tambah absen baru */
            $add ="INSERT INTO absen (user_id,
                  tanggal,
                  lokasi_id,
                  jam_kerja_id,
                  jam_kerja_in,
                  jam_kerja_toleransi,
                  jam_kerja_out,
                  absen_in,
                  absen_out,
                  foto_in,
                  foto_out,
                  status_masuk,
                  status_pulang,
                  kehadiran,
                  latitude_longtitude_in,
                  latitude_longtitude_out,
                  radius,
                  tipe,
                  keterangan) values('$data_pegawai[user_id]',
                  '$date',
                  '$data_pegawai[lokasi_id]',
                  '$data_jam_kerja[jam_kerja_master_id]',
                  '$data_jam_kerja[jam_masuk]',
                  '$data_jam_kerja[jam_telat]',
                  '$data_jam_kerja[jam_pulang]',
                  '$time_sekarang', /** absen masuk */
                  '', /** Absen pulang kosong */
                  '', /** Foto masuk kosong */
                  '', /** Foto pulang kosong */
                  '$status_in',
                  '', /** Status pulang kosong */
                  'Hadir', /** 1. Hadir */
                  '$latitude',
                  '', /** Latitude out */
                  'N',
                  'qrcode',
                  '-')"; /** Keterangan Kosong */
            if($connection->query($add) === false) { 
              echo'Sepertinya Sistem Kami sedang error!';
              die($connection->error.__LINE__); 
          } else{
              echo'success/Terimakasih "'.$data_pegawai['nama_lengkap'].'", Absensi Anda berhasil pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_sekarang.' Selamat Bekerja!';
              if($data_api_wa['active']=='Y'){
                KirimWa($nomorwa,$isipesan,$link,$token);
              }
          }
        
        }else{
          /** Jika sudah absen masuk */
          echo'success/Terimakasih "'.$data_pegawai['nama_lengkap'].'", Absensi Anda berhasil pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time_sekarang.' Selamat Bekerja!';
        }
        
      }else{
        /** Jika jadwaltidak ditemukan */
        echo'Hari ini tidak Ada jadwal/jam kerja!';
      }

    }else{
      /** Jika siswa tidak ditemukan */
      echo'Qr Code/User tidak ditemukan, silahkan hubungi Admin!';
    }
        
  }else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }



/** Absen Out */
break;
case 'absen-out':
$error = array();

    if (empty($_POST['qrcode'])) {
      $error[] = 'Qrcode tidak boleh kosong';
    } else {
      $qrcode = anti_injection($_POST['qrcode']);
    }

    if (empty($_POST['latitude'])) {
      $error[] = 'Lokasi tidak ditemukan, silahkan izinkan lokasi Anda';
    } else {
      $latitude = anti_injection($_POST['latitude']);
    }

  if (empty($error)) {

    $query_pegawai ="SELECT user_id,telp,nama_lengkap,lokasi_id FROM user WHERE qrcode='$qrcode'";
    $result_pegawai = $connection->query($query_pegawai);
    if ($result_pegawai->num_rows > 0){
        $data_pegawai     = $result_pegawai->fetch_assoc();
        $nomorwa        = $data_pegawai['telp'];

        $query_jam_kerja ="SELECT user_jam_kerja.user_jam_kerja_id,jam_kerja_master.jam_kerja_master_id,jam_kerja.jam_masuk,jam_kerja.jam_telat,jam_kerja.jam_pulang FROM user_jam_kerja
        LEFT JOIN jam_kerja_master ON user_jam_kerja.jam_kerja_master_id=jam_kerja_master.jam_kerja_master_id
        LEFT JOIN jam_kerja ON jam_kerja_master.jam_kerja_master_id=jam_kerja.jam_kerja_master_id
        WHERE user_jam_kerja.user_id='$data_pegawai[user_id]' AND hari='$hari_ini' AND user_jam_kerja.active='Y'";
        $result_jam_kerja = $connection->query($query_jam_kerja);
        
        if($result_jam_kerja->num_rows > 0){
          $data_jam_kerja = $result_jam_kerja->fetch_assoc();
          
          if($data_jam_kerja['jam_telat'] > $time){
            $status_pulang ='Pulang Cepat';
          }else{
            $status_pulang ='Tepat Waktu';
          }


        $isipesan  = 'Assalamualaikum wr wb<br>Bapak/ibu "'.$data_pegawai['nama_lengkap'].'" telah pulang dari bekerja<br>Tanggal : '.tgl_ind($date).'<br>Jam : '.$time_sekarang.'<br><br>Terimakasih';

        /** Cek Absensi Hari ini berdasarkan tanggal sekarang */
        $query_absen ="SELECT absen_id,absen_out FROM absen WHERE tanggal='$date' AND user_id='$data_pegawai[user_id]'";
        $result_absen = $connection->query($query_absen);
        if($result_absen->num_rows > 0) {
          $data_absensi = $result_absen->fetch_assoc();

          if($data_absensi['absen_out']=='00:00:00'){
            /*Update Data Absensi */
            $update ="UPDATE absen SET absen_out='$time_sekarang',
                      status_pulang='$status_pulang' WHERE tanggal='$date' AND user_id='$data_pegawai[user_id]'";
            if($connection->query($update) === false) { 
              echo'Sepertinya Sistem Kami sedang error!';
              die($connection->error.__LINE__); 
            } else{
                echo'success/Selamat Anda berhasil Absen Pulang pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time.', Sampai ketemu besok "'.$data_pegawai['nama_lengkap'].'"!';
                if($data_api_wa['active']=='Y'){
                  KirimWa($nomorwa,$isipesan,$link,$token);
                }
            }

          }else{
            /** Jika Data Absensi sudah ada makan kasih notif kembali */
            echo'success/Selamat Anda berhasil Absen Pulang pada Tanggal '.tanggal_ind($date).' dan Jam : '.$time.', Sampai ketemu besok "'.$data_pegawai['nama_lengkap'].'"!';
          }
        
        }else{
          /** Jika Data absensi masuk tidak ditemukan!*/
          echo'Sebelumnya '.$data_pegawai['nama_lengkap'].' belum pernah Absen masuk!';
        }
        
      }else{
        /** Jika jadwaltidak ditemukan */
        echo'Hari ini tidak Ada jadwal/jam bekerja!';
      }

    }else{
      /** Jika siswa tidak ditemukan */
      echo'Qr Code/User tidak ditemukan, silahkan hubungi Admin!';
    }
        
  }else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }


break;
}}