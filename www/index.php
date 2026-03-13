<?php
ob_start();
session_start();
$_SESSION['admin_id']=true;
#Define App Path
define("D_PATH", dirname(dirname(__FILE__)));
const APP_PATH = D_PATH . "/v1";

#load database
include D_PATH . "/.env/config.php";

#load routes
require APP_PATH . "/models/model.php";
require APP_PATH . "/controllers/controller.php";
require APP_PATH . "/auth/auth_controller/controller.php";
// require APP_PATH."/routes/router.php";

//dveloper coditions

//setttings_website_info
$websiteInfo = selectContent($conn, "settings_website_info", ['visibility' => 'show']);
$site_name = $websiteInfo[0]['input_name'];
$site_phone = $websiteInfo[0]['input_phone_number'];
$site_address = $websiteInfo[0]['input_address'];
// $short_text = $websiteInfo[0]['input_short_text'];
$logo_directory = $websiteInfo[0]['image_1'];
// $logo_width = $websiteInfo[0]['input_logo_width'] . "px";
$description = $websiteInfo[0]['text_description'];
$site_email = $websiteInfo[0]['input_email'];
$websiteInfoID = $websiteInfo[0]['id'];

//panel_allowed_headers
$headers = selectContent($conn, "panel_allowed_headers", ['visibility' => 'show']);
$headersArray = array_column($headers, 'input_name');
$allowedHeaders = $headersArray;

$pages = selectContent($conn, "panel_pages", ['visibility' => 'show']);
$pagesArray = array_column($pages,  'label', 'input_link');
$urlToPage = array_column($pages, 'input_link', 'label');
$urlToPage = array_map(function ($value) {
    return ltrim($value, "/");
}, $urlToPage);

$urlToFile = [];

foreach ($pages as $page) {
    $urlToFile[ltrim($page['input_link'], "/")] = $page['file_path'];
}

//settings_email_setup
// $emailInfo = selectContent($conn, "settings_email_setup", ['visibility' => 'show']);
// $site_email_setup = $emailInfo[0]['input_email'];
// $site_email_from = $emailInfo[0]['input_email_from'];
// $site_email_smtp_host = $emailInfo[0]['input_email_smtp_host'];
// $site_email_smtp_secure_type = $emailInfo[0]['input_email_smtp_secure_type'];
// $site_email_smtp_port = $emailInfo[0]['input_email_smtp_port'];
// $site_email_password = $emailInfo[0]['input_email_password'];

//website_status
$websiteStyle = selectContent($conn, "website_status", ['visibility' => 'show']);
$maintainance = $websiteStyle[0]['maintenance_status'];
$domain = $_SERVER['HTTP_HOST'];

$metakeys = $websiteInfo[0]['input_seo_keywords'];

$metaImage = $logo_directory;
$site_icon = $logo_directory;
$metaDescription = $description;

if ($websiteStyle[0]['status'] === "demo") {
  if (isset($_SESSION['image_select'])) {
    $logo_directory = $_SESSION['image_select'];
  } else {
    $metaImage = "/screenshot.png";
  }
}

if ($websiteStyle[0]['status'] == "demo") {
  if (isset($_SESSION['color'])) {
    $style_color = $_SESSION['color'];
  }
} elseif($websiteStyle[0]['status'] == "live" && isset($websiteStyle[0]['color'])) {
  $style_color =  $websiteStyle[0]['color'];
}else{
  $style_color = "21618C";
}

if ($websiteStyle[0]['status'] === "demo") {
  if (isset($_SESSION['image_select'])) {
    $logo_directory = $_SESSION['image_select'];
  }
}
if (!isset($_COOKIE['admc'])) {
  setcookie("admc", "demo20", time() + 31536000, null, null, false, false);
} else {
  // code...
}

include APP_PATH . "/ajax/ajax_router/router.php";
include APP_PATH . "/demo/demo_router/router.php";
include APP_PATH . "/payment/payment_router/router.php";
include APP_PATH . "/auth/auth_router/router.php";
include APP_PATH . "/admc_ext/ext_route/router.php";
include APP_PATH . "/routes/ajax_router.php";
include APP_PATH . "/routes/admin_router.php";
include APP_PATH . "/routes/router.php";

?>