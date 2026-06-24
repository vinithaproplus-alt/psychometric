<?php

class Upload 
{
	function multi_image_upload($file_name,$tmp_file_name,$folder_name,$field_id,$id,$field_name,$type)
	{	
		for($i=0;$i<count($file_name)-1;$i++)
		{	
			$rand = mt_rand();
			$image_fileName_db[] = $rand.'_'.$i.'.'.Upload::image_extention($type[$i]);
			$image_fileName = $rand.'_'.$i.'.'.Upload::image_extention($type[$i]); 
			$upload_file = '../upload_files/'.$folder_name.'/'.$image_fileName; 
			move_uploaded_file($tmp_file_name[$i],$upload_file);	
		}
		
		$app = $GLOBALS['app'];
		$pval[$field_name] = implode(',',$image_fileName_db);
		$app->save($pval, array($field_id.'=' => $id)); 
	  
	}
	
	function single_image_upload($file_name,$tmp_file_name,$folder_name,$field_id,$id,$field_name,$type)
	{	
	
		$rand = mt_rand(); 
		$image_fileName = $rand.'.'.Upload::image_extention($type);
		$image_fileName_db = $rand.'.'.Upload::image_extention($type); 
	    $upload_file = '../upload_files/'.$folder_name.'/'.$image_fileName; 
		move_uploaded_file($tmp_file_name,$upload_file);
		
		$app = $GLOBALS['app'];
		$pval[$field_name] = $image_fileName_db;
		
	    $image_fileName_db;
		$app->save($pval, array($field_id.'=' => $id)); 
	}
	
	function delete_other_file($folder_name,$id,$file_field_name,$table_field_name)
	{
		$app = $GLOBALS['app'];
		$data = $app->find(array('*'), array('conditions' => array($table_field_name.' = ' => $id)));
		$file_names = $data[0][$file_field_name];
		
		if(file_exists('../upload_files/'.$folder_name.'/'.$file_names) && $file_names!='')
		{
			unlink('../upload_files/'.$folder_name.'/'.$file_names);
		}
	}
	
	function other_extention($file_name)
	{
		$ext = explode('.',$file_name);  
		return $ext[1];
	}
	
	function multi_other_extention($file_name)
	{
		$ext = explode('/',$file_name);  
		return $ext[1];
	}


	function other_file_upload($file_name,$tmp_file_name,$folder_name,$field_id,$id,$field_name,$type)
	{
	
		//$rand = mt_rand();
		$rand = $file_name;
		$image_fileName = $rand.'.'.Upload::other_extention($type);
		//$image_fileName_db = $rand.'.'.Upload::other_extention($file_name);
		$image_fileName_db = $rand;
		$upload_file = '../upload_files/'.$folder_name.'/'.$image_fileName; 
		move_uploaded_file($tmp_file_name,$upload_file);
	
		$app = $GLOBALS['app'];
		$pval[$field_name] = $image_fileName_db;
		$app->save($pval, array($field_id.'=' => $id)); 
	}
	
	function multi_other_file_upload($file_name,$tmp_file_name,$folder_name,$field_id,$id,$field_name,$type,$older_image)
	{
	
	for($i=0;$i<count($file_name)-1;$i++)
		{	
		
		//$rand = mt_rand();
		 $rand = $file_name[$i];
		 $image_fileName_db[] = $rand;
		 $image_fileName = $rand.'.'.Upload::multi_other_extention($type[$i]);
		 $image_fileName = $rand;
		$upload_file = '../upload_files/'.$folder_name.'/'.$image_fileName; 
		move_uploaded_file($tmp_file_name[$i],$upload_file);
	   }
	   
	    $app = $GLOBALS['app'];
		if($older_image!='') {
		$pval[$field_name] = implode(',',$image_fileName_db). ',' .$older_image;
		} else {
		$pval[$field_name] = implode(',',$image_fileName_db);
		}
		$app->save($pval, array($field_id.'=' => $id)); 
	}
	
	function delete_other_file_upload($folder_name,$id,$file_field_name)
	{
		$app = $GLOBALS['app'];
		$data = $app->find(array('*'), array('conditions' => array('id = ' => $id)));
		$file_names = $data[0][$file_field_name];
		
		if(file_exists('../upload_files/'.$folder_name.'/'.$file_names) && $file_names!='')
		{
			unlink('../upload_files/'.$folder_name.'/'.$file_names);
		}
	}
	
	function delete_multi_images($folder_name,$field_id,$id,$file_field_name)
	{
		$app = $GLOBALS['app'];
		$data = $app->find(array('*'), array('conditions' => array($field_id.'=' => $id)));
		$file_names = explode(',',$data[0][$file_field_name]);
		
		for($i=0;$i<count($file_names);$i++) 
		{					
			if(file_exists('../upload_files/'.$folder_name.'/'.$file_names[$i]) && $file_names[$i]!='')
			{
				unlink('../upload_files/'.$folder_name.'/'.$file_names[$i]);
			}
		}
	}
	
	function delete_single_images($folder_name,$id,$file_field_name)
	{
		$app = $GLOBALS['app'];
		$data = $app->find(array('*'), array('conditions' => array(id.'=' => $id)));
		$file_names = $data[0][$file_field_name];
		
		if(file_exists('../upload_files/'.$folder_name.'/'.$file_names) && $file_names!='')
		{
			unlink('../upload_files/'.$folder_name.'/'.$file_names);
		}
	}

	function delete_single($folder_name,$id,$file_field_name)
	{
		$app = $GLOBALS['app'];
		$data = $app->find(array('*'), array('conditions' => array(id.'=' => $id)));
		$file_names = $data[0][$file_field_name];
		
		if(file_exists('../upload_files/'.$folder_name.'/'.$file_names) && $file_names!='')
		{
			unlink('../upload_files/'.$folder_name.'/'.$file_names);
		}
	}
		
	function createThumb_gif($file_src,$file_new,$width,$high='')
	{
        list($old_width,$old_height) = getimagesize($file_src);
        if($high!='')
        {
            $height = $high;
        }
        else
        {
            $height = round($width/$old_width*$old_height);
        }
        $new_img = imagecreatetruecolor($width,$height);
        $new_img_src = imagecreatefromgif($file_src);
        imagecopyresampled($new_img,$new_img_src,0,0,0,0,$width,$height,$old_width,$old_height);
        return imagegif($new_img,$file_new);
	}
	
	function createThumb_png($file_src,$file_new,$width,$high='')
	{
		list($old_width,$old_height) = getimagesize($file_src);
		if($high!='')
		{
			$height = $high;
		}
		else
		{
			$height = round($width/$old_width*$old_height);
		}
		$new_img = imagecreatetruecolor($width,$height);
		$new_img_src = imagecreatefrompng($file_src);
		imagecopyresampled($new_img,$new_img_src,0,0,0,0,$width,$height,$old_width,$old_height);
		return imagepng($new_img,$file_new);
	}

	function image_extention($image_type)
	{
        if($image_type=="image/gif")
        {   
            return $ext="gif";
        }
        if(($image_type=="image/pjpeg") || ($image_type== "image/jpeg") || ($image_type == "image/jpg"))
        {
            return $ext="jpg";
        }
        if(($image_type == "image/x-png") || ($image_type =="image/png"))
        {
            return $ext="png";
        }
		if(($image_type == "pdf") || ($image_type =="pdf"))
        {
            return $ext="pdf";
        }
		if($image_type=="application/zip")
        {   
            return $ext="zip";
        }
		if($image_type=="application/rar")
        {   
            return $ext="rar";
        }
		if($image_type=="application/octet-stream")
        {   
            return $ext="stl";
        }
		
	}
	
	
	function multi_images_edit_display($image,$folder_name)
	{
	 	$first_image = explode(',',$image);
	 	if(file_exists('../upload_files/'.$folder_name.'/'.$first_image[0]) && $first_image[0]!='')
		{
			return '<img src="../upload_files/'.$folder_name.'/'.$first_image[0].'" width="100" height="100" />';
		}	 
	}
	
	function single_images_edit_display($image,$folder_name)
	{
	 	if(file_exists('../upload_files/'.$folder_name.'/'.$image) && $image!='')
		{
			return '<img src="../upload_files/'.$folder_name.'/'.$image.'" width="100" height="100" />';
		}	 
	}
	
	function other_file_upload_edit_display($file,$folder_name)
	{
		$file_path = '../upload_files/'.$folder_name.'/'.$file; 
	 	if(file_exists($file_path) && $file!='')
		{
			return '<a target="_blank" href="'.$file_path.'">'.$file.'</a>';
		}	 
	}
	
}

/*
	   if($ext=="jpg")
            {                           
                $tmb_img_name = $dir_name.$last_id."_resize_big.$ext";
                createThumb_jpg($uploadFile,$tmb_img_name,150,75);
                chmod($uploadFile,0777);                       
            }
            if($ext=="gif")
            {   
                $tmb_img_name = $dir_name.$last_id."_resize_big.$ext";
                createThumb_gif($uploadFile,$tmb_img_name,150,75);
                chmod($uploadFile,0777);
            }
            if($ext=="png")
            {   
                $tmb_img_name = $dir_name.$last_id."_resize_big.$ext";
                createThumb_png($uploadFile,$tmb_img_name,150,75);
                chmod($uploadFile,0777);   
            }
*/
?>