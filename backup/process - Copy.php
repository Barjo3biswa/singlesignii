<?php
session_start();
include "constants.php";
$errors         = array();      // array to hold validation errors
$data           = array();      // array to pass back data
$ip=$_SERVER['REMOTE_ADDR'];
$client_ip=(explode(".",$ip)); 
if (empty($_POST['district']))
    $errors['district'] = 'District Name is required.';
if (empty($_POST['uname']))
    $errors['uname'] = 'User Name is required.';
if (empty($_POST['password']))
   $errors['password'] = 'Password is required.';
if (empty($_POST['captcha']))
   $errors['captcha'] = 'Captcha is required.';
if($_POST['captcha']!=$_SESSION['my_captcha']){
	$errors['captcha']="Captcha Mismatched ";
}
// if($client_ip[0] !='10'){
// 	$errors['con']= "You are Not Connected to NICNET or VPN";
// 	$data['success'] = false;
// 	$data['errors']  = $errors;
// }
   /////////DB Connection////////////
   $db=trim($_POST['district']);
   $host        = "host = ".VERIFY_USER_DB_HOST;
   $port        = "port = ".VERIFY_USER_DB_PORT;
   $dbname      = "dbname = $db" ;
   $credentials = "user=postgres password=postgres";
   $db = pg_connect("$host $port $dbname $credentials");
   if(!$db) {
      $errors['db']= "Error : Database Server Error";
   }
   //var_dump($errors);
   /////////////////////
   if($errors) {
		$data['success'] = false;
		$data['errors']  = $errors;
	}else {
		/////////////////Central Auth///////////////////////
		$data=central_auth($host,$port,$credentials);
		// var_dump($data);
		// exit;
		//////////////Dharitree Checking///////////////////
		if(!$data){
			$result = pg_query($db, "SELECT use_name as use_name,user_code as code,nocuser as noc,dist_code as dist_code,subdiv_code,cir_code,mouza_pargona_code,lot_no,user_map FROM 
			loginuser_table where use_name='$_POST[uname]' and dis_enb_option='E' and prev_password1='$_POST[password]' ");
			
			if (!$result) {
			  $errors['db']= "Error : Database Server Error";
			  $data['success'] = false;
			  $data['errors']  = $errors;
			}
			while ($row = pg_fetch_row($result)) {
			  $database=databaseSwitch($row[3]);
			  $data['values']=array(
						'username'=>$row[0],
						'code'=>$row[1],
						'dharitree'=>1,
						'noc'=>$row[2],
						//'bhunaksha'=>$row[3],
						'dist_code'=>$row[3],
						'subdiv_code'=>$row[4],
						'cir_code'=>$row[5],
						'mouza_pargona_code'=>$row[6],
						'lot_no'=>$row[7],
						'map'=>$row[8],
						'database'=>$database,
						'dbname'=>$dbname,
						'secret'=>$_POST['password']
			  );
			  $_SESSION["credentials"]=$data['values'];
			  $data['success'] = true;
			  $data['message'] = 'Success!';
			  break;
			}
			//var_dump($row);
			///////////For Noc Users//////////////////
			if(!$row){
			$dbname      = "dbname =nocmaster";
			$db = pg_connect("$host $port $dbname $credentials");
			$pass=md5($_POST['password']);
			$result = pg_query($db,"SELECT usnm as use_name,usroll as code,distcode as dist_code,subdivcode,circlecode,mouzacode,lotno,user_map 
			FROM user1 where usnm='$_POST[uname]' and userstat='A' and passwd='$pass'");
			
			while ($row = pg_fetch_row($result)) {
				$data['values']=array(
							'username'=>$row[0],
							'code'=>$row[1],
							'dharitree'=>null,
							'noc'=>$row[0],
							'bhunaksha'=>null,
							'dist_code'=>$row[2],
							'subdiv_code'=>$row[3],
							'cir_code'=>$row[4],
							'mouza_pargona_code'=>$row[5],
							'lot_no'=>$row[6],
							'map'=>$row[7],
							'database'=>$_POST['district'],
							'dbname'=>$dbname,
							'secret'=>$_POST['password']
				  );
				  $_SESSION["credentials"]=$data['values'];
				  $data['success'] = true;
				  $data['message'] = 'Success!';
				}
			}
		}
		//////////////////////////////////////////
	}
	if(!$data){
		  $errors['db']= "No User Found";
		  $data['success'] = false;
		  $data['errors']  = $errors;
		}
	echo json_encode($data);
function central_auth($host,$port,$credentials){
	$data=array();
	$pass=md5($_POST['password']);
	$dbname      = "dbname = central_auth";
	$db = pg_connect("$host $port $dbname $credentials");
	$result = pg_query($db,"SELECT dhar_user as use_name,noc_user as code ,dist_code as dist_code,
	subdiv_code,cir_code,mouza_pargona_code,lot_no FROM central_auth 
	where (dhar_user='$_POST[uname]' or noc_user='$_POST[uname]') and password='$pass' ");//
		while ($row = pg_fetch_row($result)) {
			if(!$row){
				return false;
				break;
			}
			$database=databaseSwitch($row[2]);
			$data['values']=array(
						'username'=>$row[0],
						'code'=>$row[1],
						'dharitree'=>$row[0],
						'noc'=>$row[1],
						'bhunaksha'=>null,
						'dist_code'=>$row[2],
						'subdiv_code'=>$row[3],
						'cir_code'=>$row[4],
						'mouza_pargona_code'=>$row[5],
						'lot_no'=>$row[6],
						'map'=>'y',
						'database'=>$database,
						'dbname'=>$dbname,
						'secret'=>$_POST['password']
			  );
			  $_SESSION["credentials"]=$data['values'];
			  $data['success'] = true;
			  $data['message'] = 'Success!';
			 }

		return $data;
}
function databaseSwitch($val){
	switch ($val) {
			  case '01':
			    return $database='dha26';
			    break;
			  case '02':
			    return $database='dha3';
			    break;
			  case '03':
			    return $database='dha8';
			    break;
			  case '38':
			    return $database='dha25';
			    break;
			  case '05':
			    return $database='dha1';
			    break;
			  case '06':
			    return $database='dha11';
			    break;
			  case '07':
			    return $database='dha7';
			    break;
			  case '08':
			    return $database='dha19';
			    break;
			  case '37':
			    return $database='dha22';
			    break;
			  case '10':
			    return $database='dha24';
			    break;
			  case '11':
			    return $database='dha12';
			    break;
			  case '12':
			    return $database='dha13';
			    break;
			  case '13':
			    return $database='dha2';
			    break;
			  case '14':
			    return $database='dha6';
			    break;
			  case '15':
			    return $database='dha5';
			    break;
			  case '16':
			    return $database='dha14';
			    break;
			  case '17':
			    return $database='dha4';
			    break;
			  case '18':
			    return $database='dha9';
			    break;
			  case '35':
			    return $database='dha20';
			    break;
			  case '36':
			    return $database='dha21';
			    break;
			  case '21':
			    return $database='dha18';
			    break;
			  case '24':
			    return $database='dha10';
			    break;
			  case '25':
			    return $database='dha23';
			    break;
			  case '32':
			    return $database='dha15';
			    break;
			  case '33':
			    return $database='dha16';
			    break;
			  case '34':
			    return $database='dha17';
			    break;
			  case '38':
			    return $database='dha25';
			    break;
			  case '39':
			    return $database='dha39';
			    break;
			  default:
			    exit;
			}
}