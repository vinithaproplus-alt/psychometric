<?php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL ^ E_NOTICE);

date_default_timezone_set("Australia/Melbourne");

define('ROOT_PATH', '');

$page_title  = 'Report List';
$module_name = 'report_list';
$base_url    = "http://localhost/psychometric/psychometric/";

include ROOT_PATH . 'includes/config.php';

$mod = isset($_GET['mod']) ? $_GET['mod'] : (isset($_POST['mod']) ? $_POST['mod'] : '');

if ($app->is_logged_in() !== true) {
    if ($mod == 'Ajax') {
        echo "session_timed_out";
        exit;
    } else {
        header('Location: index.php');
        exit;
    }
}

$pval              = isset($_POST['pval'])   ? $_POST['pval']   : '';
$uval['id']        = isset($_GET['id'])      ? $_GET['id']      : (isset($_POST['id'])      ? $_POST['id']      : '');
$type              = isset($_GET['type'])    ? $_GET['type']    : (isset($_POST['type'])    ? $_POST['type']    : '');
$page_no           = isset($_GET['page_no']) ? $_GET['page_no'] : (isset($_POST['page_no']) ? $_POST['page_no'] : '');
$change_status_array['status'] = isset($_GET['status']) ? $_GET['status'] : (isset($_POST['status']) ? $_POST['status'] : '');

if ($page_no <= 0) {
    $page_no = 1;
}

class main
{
    function test_list()
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . TESTLIST . " WHERE status=1 AND test_name!='' LIMIT 0,15";
        return $app->getrows($query);
    }

    function user_group()
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . USERS . " WHERE group_id!='0' GROUP BY group_id";
        return $app->getrows($query);
    }

    function settings()
    {
        $app = $GLOBALS['app'];
        $app->access_table = GENERAL_SETTINGS;
        return $app->find(array('*'), array('conditions' => array('id  = ' => 1)));
    }

    function listview()
    {
        $app = $GLOBALS['app'];

        $search_term = isset($_GET['search_term']) ? trim($_GET['search_term']) : '';
        $user_group  = isset($_GET['user_group'])  ? $_GET['user_group']        : '';
        $approve_all = isset($_GET['approve_all']) ? $_GET['approve_all']       : '';
        $test_code   = isset($_GET['test_code'])   ? $_GET['test_code']         : '';

        // Build status / test-code SQL fragments
        if ($approve_all !== '') {
            $teststatus_with_and   = "AND status='"  . $app->escape($approve_all) . "' ";
            $teststatus_standalone = "status='"      . $app->escape($approve_all) . "' ";
        } else {
            $teststatus_with_and   = "AND 1=1 ";
            $teststatus_standalone = "1=1 ";
        }

        if ($test_code !== '') {
            $testcodestatus_with_and   = "AND test_id='" . $app->escape($test_code) . "' ";
            $testcodestatus_standalone = "test_id='"     . $app->escape($test_code) . "' ";
        } else {
            $testcodestatus_with_and   = "AND 1=1 ";
            $testcodestatus_standalone = "1=1 ";
        }

        // FIX: corrected search+group combined logic
        if ($search_term !== '' || $user_group !== '') {

            $st  = $app->escape($search_term);
            $grp = $app->escape($user_group);

            if ($search_term !== '' && $user_group !== '') {
                $query_user = "SELECT * FROM " . USERS
                    . " WHERE (first_name LIKE '%$st%' OR last_name LIKE '%$st%' OR email LIKE '%$st%')"
                    . " AND group_id='$grp' ORDER BY id DESC";
            } elseif ($search_term !== '') {
                $query_user = "SELECT * FROM " . USERS
                    . " WHERE (first_name LIKE '%$st%' OR last_name LIKE '%$st%' OR email LIKE '%$st%' OR email='$st')"
                    . " ORDER BY id DESC";
            } else {
                $query_user = "SELECT * FROM " . USERS
                    . " WHERE group_id='$grp' ORDER BY id DESC";
            }

            $data_cnt_user = $app->getrows($query_user);

            // FIX: return empty array immediately if no users found
            if (empty($data_cnt_user)) {
                return array();
            }

            $usid = array();
            foreach ($data_cnt_user as $item) {
                $usid[] = (int)$item['id'];
            }
            $uid = implode(',', $usid);

            $query = "SELECT user_id, test_id FROM " . TESTSCORE
                . " WHERE user_id IN ($uid) "
                . $teststatus_with_and
                . $testcodestatus_with_and
                . " GROUP BY user_id, test_id";

        } else {
            $query = "SELECT user_id, test_id FROM " . TESTSCORE
                . " WHERE $teststatus_standalone AND $testcodestatus_standalone"
                . " GROUP BY user_id, test_id";
        }

        $data_cnt = $app->getrows($query);
        $count    = count($data_cnt);

        // FIX: return empty array (not NULL) when no records — this was the blank page cause
        if ($count === 0) {
            return array();
        }

        Paging::set_max($count);
        Paging::calc();

        // TEMP DEBUG — remove this line once page count is confirmed correct
        echo "<!-- DEBUG: count=$count per_page=" . Paging::$per_page . " pages=" . Paging::$pages . " current_page=" . Paging::$current_page . " -->";

        $query .= ' ' . Paging::get_sql_limit();
        return $app->getrows($query);
    }

    function user_details($uid)
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . USERS . " WHERE id=" . (int)$uid;
        return $app->getrows($query);
    }

    function test_details($test_code)
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . TESTLIST . " WHERE test_code='" . $app->escape($test_code) . "'";
        return $app->getrows($query);
    }

    function test_links()
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . TESTLINKS;
        return $app->getrows($query);
    }

    function get_report_id($tid)
    {
        $app   = $GLOBALS['app'];
        $query = "SELECT * FROM " . TESTLIST . " WHERE test_code='" . $app->escape($tid) . "'";
        $report_details = $app->getrows($query);
        return $report_details[0]['report_id'];
    }

    function send_sms($mobile_number, $message)
    {
        $api_key = "45B6538F23EC7E";
        $postUrl = "http://sms.propluslogics.com/app/smsapi/index.php";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $postUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,
            "key=$api_key&campaign=1&routeid=20&type=text"
            . "&contacts=" . urlencode($mobile_number)
            . "&senderid=CHALOM&msg=" . urlencode($message)
        );
        curl_exec($ch);
        curl_close($ch);
    }
}

// Paging bootstrap
Paging::set_per_page(ROWS_PER_PAGE);
Paging::set_current_page($page_no);
$seriol_no = Paging::get_first_id() + 1;

$app = $GLOBALS['app'];
$app->access_table = TESTSCORE;

switch ($type) {

    case 'exists':
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        $query = "SELECT email FROM " . TESTSCORE
            . " WHERE id!='" . $app->escape($uval['id']) . "'"
            . " AND status=1 AND email='" . $app->escape($email) . "'";
        $data = $app->getrows($query);
        echo count($data);
        exit;

    case 'edit':
        $data = $app->find(array('*'), array('conditions' => array('id = ' => $uval['id'])));
        $pval = $data[0];
        // fall through to create

    case 'create':
        include ADMIN_LAYOUT_PATH . 'forms/' . $module_name . '.html';
        break;

    case 'download':
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL            => "http://api.onlinepsychometrictest.com/report_pdf",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => "POST",
            CURLOPT_POSTFIELDS     =>
                "secretCode=107b4d42ab435980e40d22bdd1e175a1"
                . "&inviteCode=" . (isset($_GET['invitecode']) ? $_GET['invitecode'] : '')
                . "&reportID="   . (isset($_GET['rid'])        ? $_GET['rid']        : ''),
        ));
        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        $filename = (isset($_GET['user_name']) ? $_GET['user_name'] : '')
            . '_' . (isset($_GET['testcode']) ? $_GET['testcode'] : '')
            . '_report.pdf';

        if ($err) {
            echo "cURL Error: " . $err;
        } else {
            header("Cache-Control: public");
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header("Content-Type: application/pdf");
            header("Content-Transfer-Encoding: binary");
            echo $response;
        }
        break;

    case 'delete':
        $notice = ucfirst(str_replace('_', ' ', $module_name)) . " Deleted successfully!";
        $app->delete($uval);
        // fall through

    case 'paging':
    case 'back':
        $main = new main();
        $data = $main->listview();
        include ADMIN_LAYOUT_PATH . $module_name . '.html';
        if ($type == 'delete') echo '~~' . $notice;
        if ($type == 'back') {
            echo '~~';
            include ADMIN_LAYOUT_PATH . 'common/bread_crumbs.html';
        }
        exit;

    case 'change_status':
        $app->save($change_status_array, array('id = ' => $uval['id']));
        echo $change_status_array['status'];
        break;

    case 'change_status_all_field':
        $val      = isset($_GET['val'])      ? $app->escape($_GET['val'])      : '';
        $testcode = isset($_GET['testcode']) ? $app->escape($_GET['testcode']) : '';
        $userid   = isset($_GET['userid'])   ? (int)$_GET['userid']            : 0;

        $app->execute("UPDATE " . TESTSCORE . " SET status='$val' WHERE test_id='$testcode' AND user_id='$userid'");

        if ($val == 1) {
            $sms_row = count($app->getrows(
                "SELECT * FROM sms_details WHERE sms_to='test_approval' AND test_code='$testcode' AND user_id='$userid'"
            ));
            if ($sms_row == 0) {
                $main_obj      = new main();
                $general       = $main_obj->settings();
                $user_rs       = $app->getrows("SELECT * FROM " . USERS . " WHERE id='$userid'");
                $mobile_number = $user_rs[0]['mobile_no'];
                $message       = "Admin approved your test report on " . $general[0]['website_name']
                    . ". View report on your dashboard. Test Code: $testcode";
                $main_obj->send_sms($mobile_number, $message);
                $app->execute("INSERT INTO sms_details (user_id, sms_to, msg, test_code, date, status)"
                    . " VALUES ('$userid','test_approval','" . $app->escape($message) . "','$testcode','" . date('Y-m-d') . "','1')");
            }
        }
        header('Location: report_list.php');
        break;

    case 'change_test_status':
        $val      = isset($_GET['val'])      ? $app->escape($_GET['val'])      : '';
        $testcode = isset($_GET['testcode']) ? $app->escape($_GET['testcode']) : '';
        $userid   = isset($_GET['userid'])   ? (int)$_GET['userid']            : 0;

        $app->execute("UPDATE " . TESTLINKS . " SET test_status='$val' WHERE test_code='$testcode' AND user_id='$userid'");

        if ($val == 1) {
            $sms_row = count($app->getrows(
                "SELECT * FROM sms_details WHERE sms_to='test_approval' AND test_code='$testcode' AND user_id='$userid'"
            ));
            if ($sms_row == 0) {
                $main_obj      = new main();
                $general       = $main_obj->settings();
                $user_rs       = $app->getrows("SELECT * FROM " . USERS . " WHERE id='$userid'");
                $mobile_number = $user_rs[0]['mobile_no'];
                $message       = "Admin approved your test report on " . $general[0]['website_name']
                    . ". View report on your dashboard. Test Code: $testcode";
                $main_obj->send_sms($mobile_number, $message);
                $app->execute("INSERT INTO sms_details (user_id, sms_to, msg, test_code, date, status)"
                    . " VALUES ('$userid','test_approval','" . $app->escape($message) . "','$testcode','" . date('Y-m-d') . "','1')");
            }
        }
        header('Location: report_list.php');
        break;

    case 'delete_report':
        $testcode = isset($_GET['testcode']) ? $app->escape($_GET['testcode']) : '';
        $userid   = isset($_GET['userid'])   ? (int)$_GET['userid']            : 0;
        $app->execute("DELETE FROM " . TESTSCORE . " WHERE test_id='$testcode' AND user_id='$userid'");
        header('Location: report_list.php');
        break;

    default:
        $main = new main();
        $data = $main->listview();

        include ADMIN_LAYOUT_PATH . 'common/header.html';
        include ADMIN_LAYOUT_PATH . $module_name . '.html';
        include ADMIN_LAYOUT_PATH . 'common/footer.html';
        break;
}
?>
