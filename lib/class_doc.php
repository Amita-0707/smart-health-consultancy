<?php
class doctor_class
{
	private $con;
	function __construct()
	{
		$this->con=new mysqli("localhost","root","","project_db");
	}
	function add_new_registration($var_name,$var_email,$var_phone,$var_age,$var_sex,$var_specialization,$var_degree,$var_dob,$var_address)
	{
		$current_date=date("Y-m-d");
	$current_time=date("h:i:s a");
	
		if($stmt=$this->con->prepare("INSERT INTO `doctor`(`name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?)"))
			{
				$stmt->bind_param("sssssssssss",$var_name,$var_email,$var_phone,$var_age,$var_sex,$var_specialization,$var_degree,$var_dob,$var_address,$current_date,$current_time);
				if($stmt->execute())
				{
					return true;
				}
				return false;
			}
	}

function get_all_registration_record()
	{
		if($stmt = $this->con->prepare("SELECT `id`, `name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time` FROM `doctor`"))
		{
			$stmt->bind_result($res_id,$res_name,$res_email,$res_phone,$res_age,$res_sex,$res_specialization,$res_degree,$res_dob,$res_address,$res_date,$res_time,$res_password);
			
			if($stmt->execute())
			{
				$data = array();
				$counter = 0;
				while($stmt->fetch())
					
				{
					$data[$counter][0]	=	$res_id;
					$data[$counter][1]	=	$res_name;
					$data[$counter][2]	=	$res_email;
					$data[$counter][3]	=	$res_phone;
					$data[$counter][4]	=	$res_age;
					$data[$counter][5]	=	$res_sex;
					$data[$counter][6]	=	$res_specialization;
					$data[$counter][7]	=	$res_degree;
					$data[$counter][8]	=	$res_dob;
					$data[$counter][9]	=	$res_address;
					$data[$counter][10]	=	$res_date;
					$data[$counter][11]	=	$res_time;
					$data[$counter][12]	=	$res_password;
					
					$counter++;
				}
				
				if(!empty($data))
				{
					return $data;
				}
				else
				{
					return false;
				}
			}
		}
	}
	
	function delete_record_from_id($delete_id)
	{
		if($stmt = $this->con->prepare("Delete from `doctor` where `id`=?"))
		{
			$stmt->bind_param("i",$delete_id);
			
			if($stmt->execute())
			{
				return true;
			}
			return false;
		}
	}
	

	
	function get_registration_data_from_id($var_edit_id)
	{
		if($stmt = $this->con->prepare("SELECT  `name`, `email`, `phone`, `age`, `sex`, `specialization`, `degree`, `dob`, `address`, `date`, `time` FROM `doctor` WHERE `id` = ?"))
		{
			$stmt->bind_param("i",$var_edit_id);
			
			$stmt->bind_result($res_id,$res_name,$res_email,$res_phone,$res_age,$res_sex,$res_specialization,$res_degree,$res_dob,$res_address,$res_date,$res_time);
			
			if($stmt->execute())
			{
				$data = array();
				if($stmt->fetch())
				{
					
					$data[0]	=	$res_id;
					$data[1]	=	$res_name;
					$data[2]	=	$res_email;
					$data[3]	=	$res_phone;
					$data[4]	=	$res_age;
					$data[5]	=	$res_sex;
					$data[6]	=	$res_specialization;
					$data[7]	=	$res_degree;
					$data[8]	=	$res_dob;
					$data[9]	=	$res_address;
					$data[10]	=	$res_date;
					$data[11]	=	$res_time;
					
					
					return $data;
				}
			}
			return false;
		}
	}
	
	function update_registration_record($var_name,$var_email,$var_phone,$var_age,$var_sex,$var_specialization,$var_degree,$var_dob,$var_address,$var_edit_id)
	{
		$current_date = date("Y-m-d");
		$current_time = date("h:i:s a");
		
		if($stmt = $this->con->prepare("UPDATE `doctor` SET ,`name`=?,`email`=?,`phone`=?,`age`=?,`sex`=?,`specialization`=?,`degree`=?,`dob`=?,`address`=?,`date`=?,`time`=? WHERE  `id`=?"))
		{
			$stmt->bind_param("ssssssssssssi",$var_name,$var_name,$var_email,$var_phone,$var_age,$var_sex, $var_specialization, $var_degree,$var_dob,$var_address,$current_time, $current_date, $var_edit_id);
			
			if($stmt->execute())
			{
				return true;
			}
			return false;
		}
	}
	

}
