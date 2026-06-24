<?php

class Validator {

	public static function validate_data ($class) {

		$data = ( isset( $_POST['pval'] ) ) ? $_POST['pval'] : $_GET['pval'];
		$vars  = get_class_vars($class);
		
		if (count( $vars) > 0 ) {
			foreach ($vars as $key => $value) {
				if( strpos( $key, '_text' ) === false ) {
					$missing_vals = self::$key($data, $value);

					if (count( $missing_vals ) > 0) {
						return '#'.implode(', #', $missing_vals) . '@@@' . $key . '_text';
					}
				}
			}
		}
	}

	public static function check_required (&$data, $fields) {

		$missing_vals = array();

		foreach ($fields as $field) {

			$data[$field] = trim($data[$field]);

			if (empty( $data[$field] )) {

				$missing_vals[$field] = 'required';

			} else if (strpos($field, 'mail') !== false)
			{
				if (!ereg( "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)+$", $data[$field] )) {

					$missing_vals[$field] = 'invalid';
				}

			} /*else if (strpos( $field, 'name' ) !== false) {

				if (!preg_match( "/^[a-zA-Z0-9-_|&'\"\. ]+$/", $data[$field] )) {
					$missing_vals[$field] = 'invalid';
				}
			}*/
		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

		return;
	}

	public static function check_file_uploaded (&$data, $fields) {
		$missing_vals = array();
		if(count($fields) > 0) {
			foreach($fields as $field) {
				$file_size = $_FILES[$field]['size'];

				if($file_size <= 0) {
					$missing_vals[$field] = 'required';
				}
			}
		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

	}

	public static function check_image_max_dimensions (&$data, $args) {
		$missing_vals = array();

		foreach($args as $key => $value) {
			$dimensions = getimagesize($_FILES[$key]['tmp_name']);

			if($dimensions[0] > $value[0] || $dimensions[1] > $value[1]) {
				$missing_vals[$field] = 'invalid';
			}

		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

	}

	public static function check_min_length ($data, $args) {

		$missing_vals = array();

		foreach ($args[0] as $field) {

			if (strlen ($data[$field]) < $args[1]) {
				$missing_vals[$field] = 'invalid';
			}
		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

		return;

	}


	public static function check_max_length ($data, $args) {

		$missing_vals = array();

		foreach ($args[0] as $field) {

			if (strlen ($data[$field]) > $args[1]) {
				$missing_vals[$field] = 'invalid';
			}
		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

		return;

	}

	public static function check_duplication($data, $fields) {

		$missing_vals = array();
		$select_fields = array( 'id' );
		$app = $GLOBALS['app'];
		$uval = $GLOBALS['uval'];

		foreach ($fields as $field) {

			$where['conditions'] = array( "$field LIKE " => $data[$field] );

			if ($uval['id']) {
				$where['conditions'] = array("$field LIKE " => $data[$field], 'id != ' => $uval['id']);
			}

			$result = $app->find($select_fields, $where);
			//print_r($result);
			//exit;

			if (count( $result ) > 0) {
				$missing_vals[$field] = 'duplicate';
				return array_keys($missing_vals);
			}

		}

		return;

	}

	public static function is_url_valid(&$data, $fields) {

		$missing_vals = array();
		foreach ($fields as $field) {
			if(!preg_match('|^http(s)?://[a-z0-9-]+(.[a-z0-9-]+)*(:[0-9]+)?(/.*)?$|i', $data[$field])) {
				$missing_vals[$field] = 'invalid';
			}
		}

		if (count( $missing_vals ) > 0) {
			return array_keys($missing_vals);
		}

	}

	public static function date_difference_check($data, $fields) {

		$start_date = $fields[0];
		$end_date = $fields[1];

		$date_format = Settings::LoadConfigurations('date_format');

		switch($date_format) {
			case '%m-%d-%Y':
				list($smonth, $sday, $syear) = explode('-', $data[$start_date]);
				list($emonth, $eday, $eyear) = explode('-', $data[$end_date]);
				break;
			case '%d-%m-%Y':
				list($sday, $smonth, $syear) = explode('-', $data[$start_date]);
				list($eday, $emonth, $eyear) = explode('-', $data[$end_date]);
				break;
		}

		$start_time = mktime(0, 0, 0, $smonth, $sday, $syear);
		$end_time = mktime(0, 0, 0, $emonth, $eday, $eyear);

		if($end_time < $start_time) {
			return array($end_date);
		}
	}
}

?>