<?php
session_start();

class databases_functions
{
	private $con;
	
	function __construct()
	{
		$this->con = new mysqli("localhost", "root", "", "groundin_stproject");
	}
	
	function save_registration_data($var_name,$var_mobile,$var_email,$var_dob,$var_password,$var_gender)
	{
		$system_date	=	date("Y-m-d");
		$system_time	=	date("h:i:s");
		
		if($stmt_obj = $this->con->prepare("INSERT INTO `slambook_table`(`name`,`mobile`, `email`, `dob`, `password`,`gender`, `date`, `time`) 
											VALUES (?,?,?,?,?,?,?,?)"))
		{
			$stmt_obj->bind_param("sissssss",$var_name,$var_mobile,$var_email,$var_dob,$var_password,$var_gender,$system_date,$system_time);
			
			if($stmt_obj->execute())
			{
				return true;
			}
			else
			{
				echo $stmt_obj->error;
			}
		}
	}
	
	function get_all_users_data()
	{
		if($stmt_obj = $this->con->prepare("SELECT `id`, `name`, `mobile`, `email`, `dob`, `password`, `gender`, `date`, `time` FROM `slambook_table`"))
		{
			$stmt_obj->bind_result($res_id,$res_name,$res_mobile,$res_email,$res_dob,$res_password,$res_gender,$res_date,$res_time);
			
			if($stmt_obj->execute())
			{
				$data = array();
				$row_counter = 0;
				while($stmt_obj->fetch())
				{
					$data[$row_counter][0] = $res_id;
					$data[$row_counter][1] = $res_name;
					$data[$row_counter][2] = $res_mobile;
					$data[$row_counter][3] = $res_email;
					$data[$row_counter][4] = $res_dob;
					$data[$row_counter][5] = $res_password;
					$data[$row_counter][6] = $res_gender;
					$data[$row_counter][7] = $res_date;
					$data[$row_counter][8] = $res_time;
					
					$row_counter++;
				}
				if(!empty($data))
				{
					return $data;
				}
				else{
					return false;
				}
			}
		}
	}
	function delete_user_record($var_delete_id)
	{
		if($stmt=$this->con->prepare("DELETE FROM `slambook_table` WHERE `id`=?"))
		{$stmt->bind_param("i",$var_delete_id);
	if($stmt->execute())
	{ 
return true;
	}
	return false;
		}
}
function get_user_record_form_id($edit_id)
{
	if($stmt=$this->con->prepare("SELECT `id`, `name`, `mobile`, `email`, `dob`, `password`, `gender`, `date`, `time` FROM `slambook_table` WHERE `id`=?"))
	{
		$stmt->bind_param("i",$edit_id);
		$stmt->bind_result($res_id,$res_name,$res_mobile,$res_email,$res_dob,$res_password,$res_gender,$res_date,$res_time);
		     if($stmt->execute())
			 {
				 if($stmt->fetch())
				 {
					 $user_data=array();
					 $user_data[0] = $res_id;
					 $user_data[1] =$res_name;
					 $user_data[2] =$res_mobile;
					 $user_data[3] =$res_email;
				     $user_data[4] =$res_dob;
				     $user_data[5] =$res_password;
				     $user_data[6] =$res_gender;
					 $user_data[7] =$res_date;
					 $user_data[8] =$res_time;
					 
					 return $user_data;
				 }
			 }
			 return false;
	}
}
function update_user_record($user_full_name,$user_mobile,$user_email,$user_dob,$user_password,$user_gender,$edit_id)
                   {
					 $system_date=date("Y-m-d");
					 $system_time=date("h:i:s");
					 
					 if($stmt=$this->con->prepare("UPDATE `slambook_table` SET `name`=?,`mobile`=?,`email`=?,`dob`=?,`password`=?,`gender`=?,`date`=?,`time`=? WHERE `id`=?"))
					 {
						 $stmt->bind_param("sissssssi",$user_full_name,$user_mobile,$user_email,$user_dob,$user_password,$user_gender,$system_date,$system_time,$edit_id);
			 
if($stmt->execute())
{
	return true;
}
return false;
					 }
				   }
				   
				 

				   
				   
				   
				   
				   
				   
				   
				   function save_question_data($var_full_name,$var_nic_name,$var_dob,$var_mobile_number,$var_address,$var_email,$var_song,$var_hobby_name,$var_moment,$var_friendship,$var_memory,$var_me,$var_advice,$var_profile_picture,$var_link_by)
	{
		$system_date	=	date("d-m-y");
		$system_time	=	date("h:i:s");
		
		if($stmt_obj = $this->con->prepare("INSERT INTO `sample`( `full_name`, `nick_name`, `dob`,  `contact_no`, `address`, `email`, `song`, `hobbies`, `moment`, `friendship`, `experience`, `describe_me`, `advice`,`date`,`time` ,`profile_picture`,`link_by`) 
											VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
		{
			$stmt_obj->bind_param("sssisssssssssssss",$var_full_name,$var_nic_name,$var_dob,$var_mobile_number,$var_address,$var_email,$var_song,$var_hobby_name,$var_moment,$var_friendship,$var_memory,$var_me,$var_advice,$system_date,$system_time,$var_profile_picture,$var_link_by);
			
			if($stmt_obj->execute())
			{
				return true;
			}
			else
			{
				echo $stmt_obj->error;
			}
		}
	}
	
	function get_all_user_data($user_id)
	{
		if($stmt_obj = $this->con->prepare("SELECT  `id`, `full_name`, `nick_name`, `dob`, `contact_no`,`address`,  `email`, `song`, `hobbies`, `moment`, `friendship`, `experience`, `describe_me`, `advice`,`date`, `time`, `profile_picture`,`link_by` FROM `sample` where `link_by`=?"))
		{ 
			$stmt_obj->bind_param("s",$user_id);
			$stmt_obj->bind_result($res_id,$res_full_name,$res_nick_name,$res_dob,$res_contact_no,$res_address,$res_email,$res_song,$res_hobbies,$res_moment,$res_friendship,$res_experience,$res_describe_me,$res_advice,$res_date,$res_time,$res_profile_picture,$res_link_by);
			
			if($stmt_obj->execute())
			{
				$data = array();
				$row_counter = 0;
				while($stmt_obj->fetch())
				{
					$data[$row_counter][0] = $res_id;
					$data[$row_counter][1] = $res_full_name;
					$data[$row_counter][2] = $res_nick_name;
					$data[$row_counter][3] = $res_dob;
					$data[$row_counter][4] = $res_contact_no;
					$data[$row_counter][5] = $res_address;
					$data[$row_counter][6] = $res_email;
					$data[$row_counter][7] = $res_song;
					$data[$row_counter][8] = $res_hobbies;
					$data[$row_counter][9] = $res_moment;
					$data[$row_counter][10] = $res_friendship;
					$data[$row_counter][11] = $res_experience;
					$data[$row_counter][12] = $res_describe_me;
					$data[$row_counter][13] = $res_advice;
				
					
					$data[$row_counter][14] = $res_date;
					$data[$row_counter][15] = $res_time;
					$data[$row_counter][16] = $res_profile_picture;
					$data[$row_counter][17] = $res_link_by;
					
					
					
					$row_counter++;
				}
				if(!empty($data))
				{
					return $data;
				}
				else{
					return false;
			}
			}
		}
     }
	 function delete_user_records($var_delete_id)
	 {
		 if($stmt=$this->con->prepare("DELETE FROM `sample` WHERE `id`=?"))
		 {
			 $stmt->bind_param ("i",$var_delete_id);
			 
			 if($stmt->execute())
			 {
				 return true;
			 }
			 return false;
		 }
	 }
	 function get_user_records_from_id($view_id)
	 {
	
	 if($stmt = $this->con->prepare("SELECT `id`, `full_name`, `nick_name`, `dob`, `contact_no`, `address`, `email`, `song`, `hobbies`, `moment`, `friendship`, `experience`, `describe_me`, `advice`, `date`, `time`, `profile_picture` FROM `sample` WHERE `id`=?"))
	 {
		
		 $stmt->bind_param("i",$view_id);
			
			$stmt->bind_result($res_id,$res_full_name,$res_nick_name, $res_dob, $res_contact_no,$res_address, $res_email, $res_song,$res_hobbies, $res_moment, $res_friendship, $res_experience, $res_describe_me, $res_advice,$res_date, $res_time,$res_profile_picture);
			
			if($stmt->execute())
			{
				if($stmt->fetch())
				{
					$user_data	=	array();
					
					$user_data[0]	=	$res_id;
				    $user_data[1]   =   $res_full_name;
					$user_data[2]   =   $res_nick_name;
                    $user_data[3]	=	$res_dob;
                    $user_data[4]	=	$res_contact_no;
					$user_data[5]   =   $res_address;
                    $user_data[6]	=	$res_email;
                    $user_data[7]   =	$res_song;
					$user_data[8]   =   $res_hobbies;
                    $user_data[9]	=	$res_moment;
                    $user_data[10]  =	$res_friendship;
                    $user_data[11]  =	$res_experience;
                    $user_data[12]	=	$res_describe_me; 
					$user_data[13]  =   $res_advice;
					$user_data[14]	=	$res_date;
					$user_data[15]	=	$res_time;
					$user_data[16]  =   $res_profile_picture;
					
					
					return $user_data;
				}
			}
			return false;
		}
	}

	function update_user_records($user_full_name,$user_nick_name,$user_dob,$user_contact_no,$user_address,$user_email,$user_song,$user_hobbies,$user_moment,$user_friendship,$user_experience,$user_describe_me,$user_advice,$system_date,$system_time,$view_id)
	{
		$system_date	=	date("Y-m-d");
		$system_time	=	date("h:i:s");
		
		if($stmt = $this->con->prepare("UPDATE `sample` SET`full_name`=?,`nick_name`=?,`dob`=?,`contact_no`=?,`address`=?,`email`=?,`song`=?,`hobbies`=?,`moment`=?,`friendship`=?,`experience`=?,`describe_me`=?,`advice`=?,`date`=?,`time`=? WHERE `id`=?"))
		{
			$stmt->bind_param("sssissssssssssssi",$user_full_name,$user_nick_name,$user_dob,$user_contact_no,$user_address,$user_email,$user_song,$user_hobbies,$user_moment,$user_friendship,$user_experience,$user_describe_me,$user_advice,$system_date,$system_time,$view_id);
	
			
			if($stmt->execute())
			{
				return true;
			}
			return false;
		}
	}
	
function get_password_from_email($email)
{
		if($stmt = $this->con->prepare("SELECT `password` FROM `slambook_table` WHERE `email`=?"))
		{
			$stmt->bind_param("s",$email);
			$stmt->bind_result($res_password);
			if($stmt->execute())
			{
				if($stmt->fetch())
				{
					
			
				   
	return $res_password;
				}
			}
			return false;
		}
}
	
	
}
?>
	