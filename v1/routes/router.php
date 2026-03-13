<?php
$uri = explode("/",$_SERVER['REQUEST_URI']);

// var_dump($urlToPage); die;

if (count($uri) > 2) {


  if (!empty($_GET)) {
  $query_string = explode("?",$uri[2])[1];
}else{
  $query_string = "";
}

  switch ($uri[1]."/".$uri[2]) {
    case 'news-detail/'.$uri[2]:
      include APP_PATH."/views/news-detail.php";
      die;
      break;
  }



}else{
  if (!empty($_GET)) {
  $query_string = explode("?",$uri[1])[1];
}else{
  $query_string = "";
}
  switch ($uri[1]) {
    case '':
    case 'home':
      include APP_PATH."/views/home.php";
      die;
      break;

    case 'about':
      include APP_PATH."/views/about.php";
      die;
      break;

    case 'contact':
      include APP_PATH."/views/contact.php";
      die;
      break;

    case 'news':
    case 'events':
      include APP_PATH."/views/news-events.php";
      die;
      break;

    case 'news-detail':
      include APP_PATH."/views/news-detail.php";
      die;
      break;

    case 'community-hub':
      include APP_PATH."/views/community-hub.php";
      die;
      break;

    case 'privacy-policy':
      include APP_PATH."/views/privacy-policy.php";
      die;
      break;

    case 'tenant-opportunity':
      include APP_PATH."/views/tenant-opportunity.php";
      die;
      break;

    case 'terms-of-service':
      include APP_PATH."/views/terms-of-service.php";
      die;
      break;

    case 'contact-mail':
      include APP_PATH."/views/ajax_request/contact-us-mail-backend.php";
      die;
      break;
  }

// default:
        // var_dump($urlToFile);
        foreach ($urlToFile as $key => $value) {
          if ($key === $uri) {
              // var_dump($key, $value, $uri );
                include APP_PATH . "/views/"."{$urlToFile[$key]}.php";
                die();
            }
        }

}

?>
