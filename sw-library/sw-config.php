<?php  @session_start(); error_reporting(0);
// -------------- Koneksi Database ------------
$DB_HOST 	= 'localhost';
$DB_NAME 	= 'absentaj_absensi_v5_new_version'; // Nama database
$DB_USER 	= 'absentaj_admin'; // User Database
$DB_PASSWD  = '17050202Tjp@01'; // Password Database
// -------------- Koneksi Database ------------
@define("DB_HOST", $DB_HOST);
@define("DB_NAME", $DB_NAME);
@define("DB_USER", $DB_USER);
@define("DB_PASSWD" , $DB_PASSWD);

$connection = NEW mysqli( $DB_HOST, $DB_USER, $DB_PASSWD, $DB_NAME );
if ($connection->connect_error){
	echo 'Gagal koneksi ke database';
	exit();
} else {
	$query_site  = "SELECT * FROM setting LIMIT 1";
	$result_site = $connection->query($query_site);
	$row_site    = $result_site->fetch_assoc();
	extract($row_site);
	
	/** Pengaturan Absensi */
	$query_setting_absen 	= "SELECT timezone,tipe_absen,radius FROM setting_absen LIMIT 1";
	$result_setting_absen 	= $connection->query($query_setting_absen);
	$data_setting_absen    	= $result_setting_absen->fetch_assoc();
	date_default_timezone_set(''.$data_setting_absen['timezone'].'');

	$query_api 		= "SELECT phone,token,domain_server,active FROM whatsapp_api LIMIT 1";
	$result_api 	= $connection->query($query_api);
	$data_api_wa 	= $result_api->fetch_assoc();
	$link 			= ''.$data_api_wa['domain_server'].'/api/send-message';
	$token 			= strip_tags($data_api_wa['token']);
	$sender 		= strip_tags($data_api_wa['phone']);
}

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!function_exists('base_url')) {
	function base_url($atRoot=FALSE, $atCore=FALSE, $parse=FALSE){
	if (isset($_SERVER['HTTP_HOST'])) {
		$http = isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off' ? 'https' : 'http';
		$hostname = $_SERVER['HTTP_HOST'];
		$dir = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
		$core = preg_split('@/@', str_replace($_SERVER['DOCUMENT_ROOT'], '', realpath(dirname(__FILE__))), NULL, PREG_SPLIT_NO_EMPTY);
		$core = $core[0];
		$tmplt = $atRoot ? ($atCore ? "%s://%s/%s/" : "%s://%s/") : ($atCore ? "%s://%s/%s/" : "%s://%s%s");
		$end = $atRoot ? ($atCore ? $core : $hostname) : ($atCore ? $core : $dir);
		$base_url = sprintf( $tmplt, $http, $hostname, $end );
	}
	else $base_url = 'http://localhost/';
		if ($parse) {
			$base_url = parse_url($base_url);
			if (isset($base_url['path'])) if ($base_url['path'] == '/') $base_url['path'] = '';
		}
			return $base_url;
		}
}
$base_url = base_url();?>