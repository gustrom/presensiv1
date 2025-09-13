<?php if(!isset($_COOKIE['USER_KEY'])){
  //header('location:../../404');
  echo'Not Found';
  exit();
}else{
  require_once'../../sw-library/sw-config.php';
  require_once'../../sw-library/sw-function.php';
  require_once'../../module/oauth/user.php';


switch (@$_GET['action']){
  
case 'data-uraian-kerja':
if (empty($_GET['mulai']) OR empty($_GET['selesai'])){ 
  $filter = "AND YEARWEEK(tanggal)=YEARWEEK(NOW())";
} else { 
  $mulai = date('Y-m-d', strtotime($_GET['mulai']));
  $selesai = date('Y-m-d', strtotime($_GET['selesai']));
  $filter = "AND tanggal BETWEEN  '$mulai' AND '$selesai'";
}

$query_histori ="SELECT uraian_kerja_id,nama,tanggal,keterangan,status FROM uraian_kerja WHERE user_id='$data_user[user_id]' $filter ORDER BY uraian_kerja_id DESC LIMIT 10";
$result_histori = $connection->query($query_histori);
if($result_histori->num_rows > 0){
  while ($data_histori= $result_histori->fetch_assoc()){
    $uraian_kerja_id = anti_injection($data_histori['uraian_kerja_id']);
echo'
<div class="card border-0 mb-2">
    <div class="card-body">
        <div class="row">
            <div class="col align-self-center">
                <p class="text-secondary"><span class="small text-primary">'.tanggal_ind($data_histori['tanggal']).'</span></p>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col align-self-center">
              <p class="text-secondary">'.strip_tags($data_histori['nama']).'</p>
            </div>
        
            <div class="col-auto align-self-center">
                <a href="javascript:void(0);" class="btn-link text-primary btn-update mr-2" data-id="'.convert("encrypt",$data_histori['uraian_kerja_id']).'" data-tanggal="'.tanggal_ind($data_histori['tanggal']).'">
                  <i class="fa-solid fa-pencil"></i>
                </a>
          
                <a href="javascript:void(0);" class="btn-link text-danger btn-delete" data-id="'.convert("encrypt",$data_histori['uraian_kerja_id']).'">
                  <i class="fa-regular fa-trash-can"></i>
                </a>

                <a href="javascript:void(0);" class="btn btn-sm btn-link text-dark" data-toggle="collapse" data-target="#collapse'.$data_histori['uraian_kerja_id'].'" aria-expanded="false" aria-controls="collapse'.$data_histori['uraian_kerja_id'].'">
                  <i class="fas fa-ellipsis-v"></i>
                </a>

            </div>
        </div>
        <!-- Collapse -->
        <div class="collapse mt-1" id="collapse'.$data_histori['uraian_kerja_id'].'">
          <p class="text-secondary">'.strip_tags($data_histori['keterangan']).'</p>
        </div>

    </div>
</div>';
}
  echo'
  <div class="text-center show_more_main'.$uraian_kerja_id.' mt-4">
      <button data-id="'.$uraian_kerja_id.'" class="btn btn-light rounded load-more">Show more</button>
  </div>';


}else{
  echo'<div class="alert alert-secondary mt-3">Saat ini data Uraian kerja masih kosong</div>';
}

/** Moad More */
break;
case 'data-uraian-kerja-load':
$id = anti_injection($_POST['id']);

$query_count    ="SELECT COUNT(uraian_kerja_id) AS total FROM uraian_kerja WHERE uraian_kerja_id < $id ORDER BY uraian_kerja_id DESC";
$result_count   = $connection->query($query_count);
$data_count     = $result_count->fetch_assoc();
$totalRowCount  = $data_count['total'];

$showLimit = 10;
$query_histori ="SELECT uraian_kerja_id,nama,tanggal,keterangan,status FROM uraian_kerja WHERE user_id='$data_user[user_id]' AND uraian_kerja_id < $id ORDER BY uraian_kerja_id DESC LIMIT $showLimit";
$result_histori = $connection->query($query_histori);

if($result_histori->num_rows > 0){
  while ($data_histori= $result_histori->fetch_assoc()){
echo'
<div class="card border-0 mb-2">
<div class="card-body">
<div class="row">
    <div class="col align-self-center">
        <p class="text-secondary"><span class="small text-primary">'.tanggal_ind($data_histori['tanggal']).'</span></p>
    </div>
</div>

<div class="row align-items-center">
    <div class="col align-self-center">
      <p class="text-secondary">'.strip_tags($data_histori['nama']).'</p>
    </div>

    <div class="col-auto align-self-center">
        <a href="javascript:void(0);" class="btn-link text-primary btn-update mr-2" data-id="'.convert("encrypt",$data_histori['uraian_kerja_id']).'" data-tanggal="'.tanggal_ind($data_histori['tanggal']).'">
          <i class="fa-solid fa-pencil"></i>
        </a>
  
        <a href="javascript:void(0);" class="btn-link text-danger btn-delete" data-id="'.convert("encrypt",$data_histori['uraian_kerja_id']).'">
          <i class="fa-regular fa-trash-can"></i>
        </a>

        <a href="javascript:void(0);" class="btn btn-sm btn-link text-dark" data-toggle="collapse" data-target="#collapse'.$data_histori['uraian_kerja_id'].'" aria-expanded="false" aria-controls="collapse'.$data_histori['uraian_kerja_id'].'">
          <i class="fas fa-ellipsis-v"></i>
        </a>

      </div>
  </div>
  <!-- Collapse -->
  <div class="collapse mt-1" id="collapse'.$data_histori['uraian_kerja_id'].'">
    <p class="text-secondary">'.strip_tags($data_histori['keterangan']).'</p>
  </div>

  </div>
</div>';
}

if($totalRowCount > $showLimit){
  echo'
  <div class="text-center show_more_main'.$uraian_kerja_id.' mt-4">
      <button data-id="'.$uraian_kerja_id.'" class="btn btn-light rounded load-more">Show more</button>
  </div>';
  }

}else{
  echo'<div class="alert alert-secondary mt-3">Saat ini data Uraian kerja sudah tidak ada!</div>';
}


/** Tambah baru dan update Data */
break;
case 'add':
    $error = array();
    if (empty($_POST['nama'])) { 
      $error[] = 'Nama Uraian Kerja tidak boleh kosong';
    } else {
      $nama = htmlentities(strip_tags($_POST['nama']));
    }

    if (empty($_POST['tanggal'])) { 
      $error[] = 'Tanggal tidak boleh kosong';
    } else {
      $tanggal = date('Y-m-d', strtotime($_POST['tanggal']));
    }

    if (empty($_POST['keterangan'])) { 
      $error[] = 'Keterangan tidak boleh kosong';
    } else {
      $keterangan = anti_injection($_POST['keterangan']);
    }

    if (empty($error)){
          $add ="INSERT INTO uraian_kerja (user_id,
                  nama,
                  tanggal,
                  keterangan,
                  date,
                  time,
                  status) values('$data_user[user_id]',
                  '$nama',
                  '$tanggal',
                  '$keterangan',
                  '$date',
                  '$time_sekarang',
                  'Y')";

            $notifikasi ="INSERT INTO notifikasi (user_id,
                    nama,
                    keterangan,
                    link,
                    tanggal,
                    datetime,
                    tipe,
                    status) values('$data_user[user_id]',
                    '$data_user[nama_lengkap]',
                    'Baru saja menambah Uraian kerja',
                    'uraian-kerja',
                    '$tanggal',
                    '$timeNow',
                    '1',
                    'N')";
            
            if($connection->query($add) === false) { 
              echo'Sepertinya Sistem Kami sedang error!';
              die($connection->error.__LINE__); 
            } else{
              echo'success';
              $connection->query($notifikasi);
            }
          }else{       
            foreach ($error as $key => $values) {            
                echo"$values\n";
            }
        }
 


/** Get Update Data Izin */
break;
case 'get-data-update':
$id       = anti_injection(convert("decrypt",$_POST['id']));
$query_uraian  = "SELECT * FROM uraian_kerja WHERE user_id='$data_user[user_id]' AND uraian_kerja_id='$id'";
$result_uraian = $connection->query($query_uraian);
if($result_uraian->num_rows > 0){
  while ($data_uraian = $result_uraian->fetch_assoc()) {
    $data['uraian_kerja_id']  = anti_injection($data_uraian["uraian_kerja_id"]);
    $data['nama']             = htmlentities($data_uraian["nama"]);
    $data['tanggal']          = tanggal_ind($data_uraian["tanggal"]);
    $data['keterangan']       = strip_tags($data_uraian["keterangan"]);
  }
  echo json_encode($data);
}else{

}

/** Update */
break;
case 'update':
$error = array();
  if (empty($_POST['id'])) { 
    $id ='';
  } else {
    $id = anti_injection($_POST['id']);
  }

  if (empty($_POST['nama'])) { 
    $error[] = 'Nama Uraian Kerja tidak boleh kosong';
  } else {
    $nama = htmlentities(strip_tags($_POST['nama']));
  }

  if (empty($_POST['tanggal'])) { 
    $error[] = 'Tanggal tidak boleh kosong';
  } else {
    $tanggal = date('Y-m-d', strtotime($_POST['tanggal']));
  }

  if (empty($_POST['keterangan'])) { 
    $error[] = 'Keterangan tidak boleh kosong';
  } else {
    $keterangan = anti_injection($_POST['keterangan']);
  }

  if (empty($error)){
    $update="UPDATE uraian_kerja SET nama='$nama',
            tanggal='$tanggal',
            keterangan='$keterangan',
            date='$date',
            time='$time_sekarang' WHERE user_id='$data_user[user_id]' AND uraian_kerja_id='$id'"; 
        if($connection->query($update) === false) { 
          echo'Sepertinya Sistem Kami sedang error!';
          die($connection->error.__LINE__); 
        } else{
          echo'success';
        }
    }else{       
      foreach ($error as $key => $values) {            
          echo"$values\n";
      }
  }



  /** Delete*/
  break;
  case 'delete':
      $id       = anti_injection(convert("decrypt",$_POST['id']));
      $deleted = "DELETE FROM uraian_kerja WHERE uraian_kerja_id='$id'";
      if($connection->query($deleted) === true) {
        echo'success';
      } else { 
        echo'Data tidak berhasil dihapus.!';
        die($connection->error.__LINE__);
      }

    break;
  }
}