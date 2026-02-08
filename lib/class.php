<?php
date_default_timezone_set("Asia/Kolkata");
session_start();

$con = new mysqli("localhost", "root", "", "groundin_stproject");

class project_class
{
	private $con;
	function __construct()
	{
		$this->con = new mysqli("localhost", "root", "", "groundin_stproject");
	}
	
	
	function add_new_patient_registration($var_name, $_email, $var_password, $var_dob, $var_gender, $var_phone, $var_address)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");

		if ($stmt = $this->con->prepare("INSERT INTO `patient`(`name`, `email`, `password`, `dob`, `gender`, `phone`, `address`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?)")) {
			$stmt->bind_param("sssssssss", $var_name, $_email, $var_password, $var_dob, $var_gender, $var_phone, $var_address, $current_date, $current_time);
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}

	function get_all_patient_registration_records()
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `name`, `email`, `password`, `dob`, `gender`, `phone`, `address`, `date`, `time` FROM `patient`")) {
			$stmt->bind_result($res_id, $res_name, $res_email, $res_password, $res_dob, $res_gender, $res_phone, $res_address, $res_date, $res_time);
			if ($stmt->execute()) {
				$data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$data[$counter][0] = $res_id;
					$data[$counter][1] = $res_name;
					$data[$counter][2] = $res_email;
					$data[$counter][3] = $res_password;
					$data[$counter][4] = $res_dob;
					$data[$counter][5] = $res_gender;
					$data[$counter][6] = $res_phone;
					$data[$counter][7] = $res_address;
					$data[$counter][8] = $res_date;
					$data[$counter][9] = $res_time;
					$counter++;
				}
				if (!empty($data)) {
					return $data;
				} else {
					return false;
				}
			}
		}
	}
	function delete_patient_record_from_id($delete_id)
	{
		if ($stmt = $this->con->prepare("DELETE FROM `patient` WHERE `id`=?")) {
			$stmt->bind_param("i", $delete_id);
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	function get_all_patient_registration_data_from_id($var_edit_id)
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `name`, `email`, `password`, `dob`, `gender`, `phone`, `address`, `date`, `time` FROM `patient` WHERE `id`=?")) {
			$stmt->bind_param("i", $var_edit_id);
			$stmt->bind_result($res_id, $res_name, $res_email, $res_password, $res_dob, $res_gender, $res_phone, $res_address, $res_date, $res_time);
			if ($stmt->execute()) {
				$data = array();
				if ($stmt->fetch()) {
					$data[0] = $res_id;
					$data[1] = $res_name;
					$data[2] = $res_email;
					$data[3] = $res_password;
					$data[4] = $res_dob;
					$data[5] = $res_gender;
					$data[6] = $res_phone;
					$data[7] = $res_address;
					$data[8] = $res_date;
					$data[9] = $res_time;

					return $data;
				}
			}
			return false;
		}
	}
	function update_patient_registration_records($var_name, $var_email, $var_password, $var_dob, $var_gender, $var_phone, $var_address, $var_edit_id)
	{
		$current_date = date("y-m-d");
		$current_time = date("h:i:s a");
		if ($stmt = $this->con->prepare("UPDATE `patient` SET `name`=?,`email`=?,`password`=?,`dob`=?,`gender`=?,`phone`=?,`address`=?,`date`=?,`time`=?, WHERE `id`=?")) {
			$stmt->bind_param("sssssssssi", $var_name, $var_email, $var_password, $var_dob, $var_gender, $var_phone, $var_address, $var_edit_id);
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	function add_new_registration($var_name, $var_email, $var_phone, $var_age, $var_sex, $var_specialization, $var_degree, $var_dob, $var_address,$var_password)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");
		
		$db_date_data = explode("/",$var_dob);
		
		$var_dob	=	$db_date_data[2].'-'.$db_date_data[1].'-'.$db_date_data[0];
		
		if ($stmt = $this->con->prepare("INSERT INTO `doctor`(`name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time`,`password`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")) {
			$stmt->bind_param("ssssssssssss", $var_name, $var_email, $var_phone, $var_age, $var_sex, $var_specialization, $var_degree, $var_dob, $var_address, $current_date, $current_time,$var_password);
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	
	function add_new_patient($var_name,$var_email,$var_password,$var_dob,$var_gender,$var_phone,$var_address)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");

		if ($stmt = $this->con->prepare("INSERT INTO `patient`(`name`, `email`, `password`, `dob`, `gender`, `phone`, `address`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?)")) 
		{
			$stmt->bind_param("sssssssss", $var_name,$var_email,$var_password,$var_dob,$var_gender,$var_phone,$var_address, $current_date, $current_time);
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	
	function add_new_hospital($var_name,$specialization,$var_phone,$var_email,$hospital_time,$var_address,$map_location)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");

		if ($stmt = $this->con->prepare("INSERT INTO `hospitals_details`(`name`, `email`, `phone`, `address`, `specialization`, `map_location`, `date`, `time`,`hospital_time`) VALUES (?,?,?,?,?,?,?,?,?)")) 
		{
			$stmt->bind_param("sssssssss", $var_name,$var_email,$var_phone,$var_address,$specialization,$map_location, $current_date, $current_time,$hospital_time);
			
			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}

	function get_all_registration_record()
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time` FROM `doctor`")) {
			$stmt->bind_result($res_id, $res_name, $res_email, $res_phone, $res_age, $res_sex, $res_specialization, $res_degree, $res_dob, $res_address, $res_date, $res_time);

			if ($stmt->execute()) {
				$data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$data[$counter][0] = $res_id;
					$data[$counter][1] = $res_name;
					$data[$counter][2] = $res_email;
					$data[$counter][3] = $res_phone;
					$data[$counter][4] = $res_age;
					$data[$counter][5] = $res_sex;
					$data[$counter][6] = $res_specialization;
					$data[$counter][7] = $res_degree;
					$data[$counter][8] = $res_dob;
					$data[$counter][9] = $res_address;
					$data[$counter][10] = $res_date;
					$data[$counter][11] = $res_time;

					$counter++;
				}

				if (!empty($data)) {
					return $data;
				} else {
					return false;
				}
			}
		}
	}
	
	function get_all_hospital_record()
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `name`, `email`, `phone`, `address`, `specialization`, `map_location`, `date`, `time`, `hospital_time` FROM `hospitals_details`")) {
			$stmt->bind_result($res_id, $res_name, $res_email, $res_phone, $address, $specialization, $map_location, $res_date, $res_time,$hospital_time);

			if ($stmt->execute()) {
				$data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$data[$counter][0] = $res_id;
					$data[$counter][1] = $res_name;
					$data[$counter][2] = $res_email;
					$data[$counter][3] = $res_phone;
					$data[$counter][4] = $address;
					$data[$counter][5] = $specialization;
					$data[$counter][6] = $map_location;
					$data[$counter][7] = $res_date;
					$data[$counter][8] = $res_time;
					$data[$counter][9] = $hospital_time;

					$counter++;
				}

				if (!empty($data)) {
					return $data;
				} else {
					return false;
				}
			}
		}
	}

	function delete_record_from_id($delete_id)
	{
		if ($stmt = $this->con->prepare("Delete from `doctor` where `id`=?")) {
			$stmt->bind_param("i", $delete_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	
	function delete_record_from_doctor($delete_id)
	{
		if ($stmt = $this->con->prepare("Delete from `doctor` where `id`=?")) {
			$stmt->bind_param("i", $delete_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	
	function delete_record_from_hospital($delete_id)
	{
		if ($stmt = $this->con->prepare("Delete from `hospitals_details` where `id`=?")) {
			$stmt->bind_param("i", $delete_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}



	function get_registration_data_from_id($var_edit_id)
	{
		if ($stmt = $this->con->prepare("SELECT  `name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time` FROM `doctor` WHERE `id` = ?")) {
			$stmt->bind_param("i", $var_edit_id);

			$stmt->bind_result($res_id, $res_name, $res_email, $res_phone, $res_age, $res_sex, $res_specialization, $res_degree, $res_dob, $res_address, $res_date, $res_time);

			if ($stmt->execute()) {
				$data = array();
				if ($stmt->fetch()) {

					$data[0] = $res_id;
					$data[1] = $res_name;
					$data[2] = $res_email;
					$data[3] = $res_phone;
					$data[4] = $res_age;
					$data[5] = $res_sex;
					$data[6] = $res_specialization;
					$data[7] = $res_degree;
					$data[8] = $res_dob;
					$data[9] = $res_address;
					$data[10] = $res_date;
					$data[11] = $res_time;


					return $data;
				}
			}
			return false;
		}
	}

	function update_registration_record($var_name, $var_email, $var_phone, $var_age, $var_sex, $var_specialization, $var_degree, $var_dob, $var_address, $var_edit_id)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");

		if ($stmt = $this->con->prepare("UPDATE `doctor` SET ,`name`=?,`email`=?,`phone`=?,`age`=?,`sex`=?,`specialization`=?,`degree`=?,`dob`=?,`address`=?,`date`=?,`time`=? WHERE  `id`=?")) {
			$stmt->bind_param("ssssssssssssi", $var_name, $var_name, $var_email, $var_phone, $var_age, $var_sex, $var_specialization, $var_degree, $var_dob, $var_address, $current_time, $current_date, $var_edit_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	function get_password_from_username($username)
	{
		if ($stmt = $this->con->prepare("SELECT `password` FROM `admin_table` WHERE `username`=?")) {
			$stmt->bind_param("s", $username);
			$stmt->bind_result($res_password);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					return $res_password;
				}
			}
			return false;
		}
	}
	
	function get_patient_name_from_mob_no($phone)
	{
		if ($stmt = $this->con->prepare("SELECT `name` FROM `patient` WHERE `phone`=?")) 
		{
			$stmt->bind_param("s", $phone);
			$stmt->bind_result($res_name);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					return $res_name;
				}
			}
			return false;
		}
	}
	
	function get_doctor_name_from_mob_no($phone)
	{
		if ($stmt = $this->con->prepare("SELECT `name` FROM `doctor` WHERE `phone`=?")) 
		{
			$stmt->bind_param("s", $phone);
			$stmt->bind_result($res_name);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					return $res_name;
				}
			}
			return false;
		}
	}
	
	function get_password_from_user($var_phone)
	{
		if ($stmt = $this->con->prepare("SELECT `password` FROM `patient` WHERE `phone` =?")) {
			$stmt->bind_param("s", $var_phone);
			$stmt->bind_result($res_password);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					return $res_password;
				}

			}
			return false;



		}
	}
	
	function get_password_from_doctor($var_phone)
	{
		if ($stmt = $this->con->prepare("SELECT `password` FROM `doctor` WHERE `phone` =?")) {
			$stmt->bind_param("s", $var_phone);
			$stmt->bind_result($res_password);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					echo $res_password;;
					return $res_password;
				}
			}
			return false;
		}
	}

	function get_password_from_admin($var_phone)
	{
		if ($stmt = $this->con->prepare("SELECT `password` FROM `admin_table` WHERE `username` =?")) {
			$stmt->bind_param("s", $var_phone);
			$stmt->bind_result($res_password);
			if ($stmt->execute()) {
				if ($stmt->fetch()) {
					echo $res_password;;
					return $res_password;
				}
			}
			return false;
		}
	}


	function add_scrap($title, $discrip,$patient_id)
	{
		$current_date = date("Y-m-d");
		$current_time = date("H:I:S A");

		if ($stmt = $this->con->prepare("INSERT INTO `exe`(`title`, `discrip`, `date`, `time`,`patient_id`) VALUES  (?,?,?,?,?)")) {

			$stmt->bind_param("sssss", $title, $discrip, $current_date, $current_time,$patient_id);
			if ($stmt->execute()) {

				return true;
			}
			return false;
		}
	}
	function get_all_data()
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `title`, `discrip`, `date`, `time` FROM `exe`")) {
			$stmt->bind_result($res_id, $res_title, $res_discrip, $res_date, $res_time);

			if ($stmt->execute()) {

				// else{$stmt->error}
				$registration_data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$registration_data[$counter][0] = $res_id;
					$registration_data[$counter][1] = $res_title;
					$registration_data[$counter][2] = $res_discrip;

					$registration_data[$counter][3] = $res_date;
					$std_dataregistration_data[$counter][4] = $res_time;

					$counter++;
				}
				if (!empty($registration_data)) {
					return $registration_data;
				} else {
					return false;
				}
			}

		}
	}
	function get_all_data_patientside($user_contact_no)
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `title`, `discrip`, `date`, `time` FROM `exe` where `patient_id`='$user_contact_no'")) {
			$stmt->bind_result($res_id, $res_title, $res_discrip, $res_date, $res_time);

			if ($stmt->execute()) {

				// else{$stmt->error}
				$registration_data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$registration_data[$counter][0] = $res_id;
					$registration_data[$counter][1] = $res_title;
					$registration_data[$counter][2] = $res_discrip;

					$registration_data[$counter][3] = $res_date;
					$std_dataregistration_data[$counter][4] = $res_time;

					$counter++;
				}
				if (!empty($registration_data)) {
					return $registration_data;
				} else {
					return false;
				}
			}

		}
	}
	function get_all_doctor()
	{
		if ($stmt = $this->con->prepare("SELECT id, name from doctor")) {
			$stmt->bind_result($id, $name);

			if ($stmt->execute()) {

				// else{$stmt->error}
				$registration_data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$registration_data[$counter][0] = $id;
					$registration_data[$counter][1] = $name;
				

					$registration_data[$counter][3] = $res_date;
					$std_dataregistration_data[$counter][4] = $res_time;

					$counter++;
				}
				if (!empty($registration_data)) {
					return $registration_data;
				} else {
					return false;
				}
			}

		}
	}
	
	
	function delete_user_info($delete_id)
	{
		if ($stmt = $this->con->prepare("DELETE FROM `exe` WHERE`id`=?")) {
			$stmt->bind_param("i", $delete_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	function get_scrap_update_data($update_id)
	{
		echo 333;
		$date = date("Y-m-d");
		$time = date("H:i:s");
		if ($stmt = $this->con->prepare("SELECT `title`, `discrip`, `date`, `time` FROM `exe`  WHERE `id`=?")) {

			$stmt->bind_param("i", $update_id);
			$stmt->bind_result($res_title, $res_discrip, $res_date, $res_time);
			if ($stmt->execute()) {
				echo 88;
				$registration_data = array();
				if ($stmt->fetch()) {
					//$registration_data[0] = $res_id;
					$registration_data[1] = $res_title;
					$registration_data[2] = $res_discrip;

					$registration_data[3] = $res_date;
					$registration_data[4] = $res_time;


					return $registration_data;
				}
			}
			return false;

		}
	}
	function update_user_info( $title, $discrip,$update_id)
	{echo 33;
		//echo $update_id;
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");
		if ($stmt = $this->con->prepare("UPDATE `exe` SET `title`=?,`discrip`=? WHERE `id` =?")) {

			$stmt->bind_param("ssi", $title, $discrip, $update_id);

			if ($stmt->execute()) {
				echo 99;
				return true;
			}
			return false;
		}

	}


      // <!-- ------------------------------------------------------------------------------------------------------ -->

function add_scrap_diet($title, $discrip,$patient_id)
	{


		$current_date = date("Y-m-d");
		$current_time = date("H:I:S A");

		if ($stmt = $this->con->prepare("INSERT INTO `diet`( `title`, `discrip`, `date`, `time`,`patient_id`) VALUES (?,?,?,?,?)")) {

			$stmt->bind_param("sssss", $title, $discrip, $current_date, $current_time,$patient_id);
			if ($stmt->execute()) {

				return true;
			}
			return false;
		}
	}
	
	
	function get_all_data_diet()
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `title`, `discrip`, `date`, `time` FROM `diet`")) {
			$stmt->bind_result($res_id, $res_title, $res_discrip, $res_date, $res_time);

			if ($stmt->execute()) {

				// else{$stmt->error}
				$registration_data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$registration_data[$counter][0] = $res_id;
					$registration_data[$counter][1] = $res_title;
					$registration_data[$counter][2] = $res_discrip;

					$registration_data[$counter][3] = $res_date;
					$std_dataregistration_data[$counter][4] = $res_time;

					$counter++;
				}
				if (!empty($registration_data)) {
					return $registration_data;
				} else {
					return false;
				}
			}

		}
	}
	
	function get_all_data_diet_patient($user_contact_no)
	{
		if ($stmt = $this->con->prepare("SELECT `id`, `title`, `discrip`, `date`, `time` FROM `diet` where `patient_id`='$user_contact_no'")) {
			$stmt->bind_result($res_id, $res_title, $res_discrip, $res_date, $res_time);

			if ($stmt->execute()) {

				// else{$stmt->error}
				$registration_data = array();
				$counter = 0;
				while ($stmt->fetch()) {
					$registration_data[$counter][0] = $res_id;
					$registration_data[$counter][1] = $res_title;
					$registration_data[$counter][2] = $res_discrip;

					$registration_data[$counter][3] = $res_date;
					$std_dataregistration_data[$counter][4] = $res_time;

					$counter++;
				}
				if (!empty($registration_data)) {
					return $registration_data;
				} else {
					return false;
				}
			}

		}
	}
	function delete_user_info_diet($delete_id)
	{
		if ($stmt = $this->con->prepare("DELETE FROM `diet` WHERE`id`=?")) {
			$stmt->bind_param("i", $delete_id);

			if ($stmt->execute()) {
				return true;
			}
			return false;
		}
	}
	function get_scrap_update_data_diet($update_id)
	{
		echo 333;
		$date = date("Y-m-d");
		$time = date("H:i:s");
		if ($stmt = $this->con->prepare("SELECT `title`, `discrip`, `date`, `time` FROM `diet`  WHERE `id`=?")) {

			$stmt->bind_param("i", $update_id);
			$stmt->bind_result($res_title, $res_discrip, $res_date, $res_time);
			if ($stmt->execute()) {
				echo 88;
				$registration_data = array();
				if ($stmt->fetch()) {
					//$registration_data[0] = $res_id;
					$registration_data[1] = $res_title;
					$registration_data[2] = $res_discrip;

					$registration_data[3] = $res_date;
					$registration_data[4] = $res_time;


					return $registration_data;
				}
			}
			return false;

		}
	}
	function update_user_info_diet( $title, $discrip,$update_id)
	{//echo 33;
		//echo $update_id;
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");
		if ($stmt = $this->con->prepare("UPDATE `diet` SET `title`=?,`discrip`=? WHERE `id` =?")) {

			$stmt->bind_param("ssi", $title, $discrip, $update_id);

			if ($stmt->execute()) {
				//echo 99;
				return true;
			}
			return false;
		}

	}

}

?>
