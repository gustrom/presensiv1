<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
  $query_role ="SELECT lihat,modifikasi,hapus FROM role WHERE modul_id='10' AND level_id='$current_user[level]'";
  $result_role = $connection->query($query_role);
  if($result_role->num_rows > 0){
    $data_role = $result_role->fetch_assoc();

  switch(@$_GET['op']){ 
    default:
echo'

<!-- Header -->
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Laporan Overtime</li>
                </ol>
              </nav>
            </div>
            
          </div>
        </div>
      </div>
    </div>
    <!-- Page content -->
    <div class="container-fluid mt--6">
      <!-- Table -->
      <div class="row">
        <div class="col">
          <div class="card pb-3">
            <!-- Card header -->
            <div class="card-header mb-2">
              <h3 class="mt-2 mb-0 text-left float-left">Laporan Overtime</h3>
              <div class="float-right">
                <button type="button" class="btn btn-outline-default btn-print" data-tipe="pdf"><i class="far fa-file-pdf"></i> PDF</button>
                <button type="button" class="btn btn-outline-primary btn-print" data-tipe="print"><i class="fas fa-print"></i> PRINT</button>
                <button type="button" class="btn btn-outline-warning btn-print" data-tipe="excel"><i class="far fa-file-excel"></i> EXCEL</button>
              </div>
            </div>

            <div class="card-body">
            <div class="row">
              <div class="col-md-1">
                Filter :
              </div>
              <div class="col-md-3">
                <div class="form-group">
                    <select class="form-control pegawai" data-toggle="select" name="pegawai" required>
                    <option value="">Semua Pegawai</option>';
                      $query_pegawai = "SELECT user_id,nama_lengkap FROM user ORDER BY user_id ASC";
                      $result_pegawai = $connection->query($query_pegawai);
                      if($result_pegawai->num_rows > 0) {
                        while($data_pegawai = $result_pegawai->fetch_assoc()){
                          echo'<option value="'.$data_pegawai['user_id'].'">'.strip_tags($data_pegawai['nama_lengkap']).'</option>';
                        }
                      }else{
                        echo'<option value="">Data tidak ditemukan</option>';
                      }
                    echo'
                    </select>
                </div>
              </div>

              <div class="col-md-3">
                  <div class="form-group">
                      <select class="form-control bulan" required>';
                      $bulan_nama =array(1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
                      for($bulan=1; $bulan<=12; $bulan++){
                        if($bulan<=$month ) {
                          echo'<option value="'.$bulan.'" selected>'.$bulan_nama[$bulan].'</option>';
                        }else { 
                          echo'<option value="'.$bulan.'">'.$bulan_nama[$bulan].'</option>'; 
                        }
                      }
                      echo'
                      </select>
                  </div>
              </div>

              <div class="col-md-3">
                <div class="form-group">
                    <select class="form-control tahun" required>';
                    $mulai= date('Y') - 1;
                    for($i = $mulai;$i<$mulai + 50;$i++){
                        $sel = $i == date('Y') ? ' selected="selected"' : '';
                        echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
                    }
                    echo'
                  </select>
                </div>
              </div>

            </div>
            </div>

            <div class="table-responsive">';
            if($data_role['lihat']=='Y'){
              echo'
              <table class="table align-items-center table-flush table-striped datatable" style="width:100%">
                <thead class="thead-light">
                  <tr>
                    <th class="text-center" width="5">No</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Tanggal</th>
                    <th>Absen Masuk</th>
                    <th>Absen Pulang</th>
                    <th width="150">Durasi Kerja</th>
                    <th class="text-left">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>';
            }else{
              hak_akses();
            }
            echo'
            </div>
          </div>
        </div>
      </div>';

  break;
  }
  }else{
    theme_404();
  }
}?>

  