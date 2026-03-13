<?php



function deafultStyles(){
  echo "
  <style>
    .logo-border{
      border-radius: 10px;
    }
  </style>
  ";
}
function detectColorCodes($string) {
    // Regular expressions to match color codes
    $hexRegex = '/#?([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})\b/';
    $rgbRegex = '/rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)/i';
    $rgbaRegex = '/rgba\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*([01](?:\.\d+)?)\s*\)/i';

    // Find all matches
    preg_match_all($hexRegex, $string, $hexMatches);
    preg_match_all($rgbRegex, $string, $rgbMatches);
    preg_match_all($rgbaRegex, $string, $rgbaMatches);

    // Process hex matches to ensure they all have a '#'
    $processedHexMatches = array_map(function($color) {
        return (strpos($color, '#') === 0) ? $color : "#$color";
    }, $hexMatches[0]);

    // Combine all matches into a single array
    $allMatches = array_merge($processedHexMatches, $rgbMatches[0], $rgbaMatches[0]);

    // If no matches found, return the original string
    if (empty($allMatches)) {
        return $string;
    }

    // Return the combined matches
    return $allMatches[0];
}

function preloader(){
  global $style_color;

  if (!empty($style_color)) {
    $color = detectColorCodes($style_color);
  }else{
    $color = "#000";
  }
  echo "
  <style>
  .mck-preloader{

    position: fixed;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #fff;
    background-position: center center;
    background-repeat: no-repeat;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 99999;
  }

  .mck-loader {
    width: 55px;
    aspect-ratio: 1;
    --g1: conic-gradient(from 90deg at top 3px left 3px,#0000 90deg,{$color} 0);
    --g2: conic-gradient(from -90deg at bottom 3px right 3px,#0000 90deg,{$color} 0);
    background:
      var(--g1),var(--g1),var(--g1),var(--g1),
      var(--g2),var(--g2),var(--g2),var(--g2);
    background-position: 0 0,100% 0,100% 100%,0 100%;
    background-size: 25px 25px;
    background-repeat: no-repeat;
    animation: l11 1.5s infinite;
  }
  @keyframes l11 {
    0%   {background-size:35px 15px,15px 15px,15px 35px,35px 35px}
    25%  {background-size:35px 35px,15px 35px,15px 15px,35px 15px}
    50%  {background-size:15px 35px,35px 35px,35px 15px,15px 15px}
    75%  {background-size:15px 15px,35px 15px,35px 35px,15px 35px}
    100% {background-size:35px 15px,15px 15px,15px 35px,35px 35px}
  }
  </style>

  <div class='mck-preloader'>
    <div class='mck-loader'></div>
  </div>


  <script>
    const _Preloader = document.querySelector('.mck-preloader');
    setTimeout(function(){
      _Preloader.style.display = 'none';
    }, 5000);
  </script>

  ";
}


if (!function_exists('previewBodyWithElipsces')) {

  function previewBodyWithElipsces($string, $count = 50, $strip = true, $url_param = ['link' => '', 'color' => "blue"])
  {
    if ($strip == true) {
      $string = strip_tags($string);
    }

    $original_string = $string;

    // var_dump($original_string);

    $words = explode(' ', $original_string);

    if (isset($url_param['color'])) {
      $url_color = "style='color:" . $url_param['color'] . " !important;'";
    } else {
      $url_color = "";
    }

    if (isset($url_param['text'])) {
      // code...
      $url_text = $url_param['text'];
    } else {
      $url_text = "read more";
    }

    if (isset($url_param['link'])) {
      if (!empty($url_param['link'])) {
        // code...
        $url = " <a href='" . $url_param['link'] . "'" . $url_color . ">" . $url_text . "</a>";
      } else {
        $url = "";
      }
    } else {
      $url = "";
    }


    // var_dump(count($words), $count);
    if (count($words) > $count) {
      $words = array_slice($words, 0, $count);
      $string = implode(' ', $words) . "...";
    }
    return $string . $url;

  }
}

if (!function_exists('stringStartWith')) {
  function stringStartWith($string, $stringToSearch)
  {
    if (strpos($string, $stringToSearch) === 0) {
      return true;
    } else {
      return false;
    }

  }
}


if (!function_exists('getallheaders')) {
  function getallheaders()
  {
    $headers = [];
    foreach ($_SERVER as $name => $value) {
      if (substr($name, 0, 5) == 'HTTP_') {
        $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
      }
    }
    return $headers;
  }
}
function addLineBreak($text, $maxLength)
{
  $result = '';
  $currentLength = 0;
  while (strlen($text) > 0) {
    if (strlen($text) > $maxLength) {
      $breakPosition = strrpos(substr($text, 0, $maxLength), ' ');
      if ($breakPosition !== false) {
        $result .= substr($text, 0, $breakPosition) . '<br>';
        $text = substr($text, $breakPosition + 1);
      } else {
        $result .= substr($text, 0, $maxLength) . '<br>';
        $text = substr($text, $maxLength);
      }
    } else {
      $result .= $text;
      $text = '';
    }
  }
  return $result;
}
function addSpanToLastThreeWords($text)
{
  // Split the text into an array of words
  $words = explode(' ', $text);

  // Check if the text has at least three words
  if (count($words) < 3) {
    return $text; // Not enough words to process
  }

  // Get the last three words
  $lastThreeWords = array_splice($words, -3);

  // Combine the last three words into a string and wrap them in a span
  $lastThreeWordsSpan = '<span>' . implode(' ', $lastThreeWords) . '</span>';

  // Combine the remaining words with the span-wrapped last three words
  $processedText = implode(' ', $words) . ' ' . $lastThreeWordsSpan;

  return $processedText;
}
function base64url_encode($s)
{
  return str_replace(array('+', '/'), array('-', '_'), base64_encode($s));
}
function base64url_decode($s)
{
  return base64_decode(str_replace(array('-', '_'), array('+', '/'), $s));
}
function cleans($string)
{
  $string = str_replace(array('[\', \']'), '', $string);
  $string = preg_replace('/\[.*\]/U', '', $string);
  $string = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '-', $string);
  $string = htmlentities($string, ENT_COMPAT, 'utf-8');
  $string = preg_replace('/&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);/i', '\\1', $string);
  $string = preg_replace(array('/[^a-z0-9]/i', '/[-]+/'), '-', $string);
  return strtolower(trim($string, '-'));
}
function cleanTime($time)
{
  $timestamp = strtotime($time) + 60 * 60;

  $time = date('H:i:s', $timestamp);
  return $time;

}
function commentCount($dbconn, $hid)
{
  $stmt = $dbconn->prepare("SELECT * FROM reply WHERE topic_id=:ti");
  $stmt->bindParam(":ti", $hid);
  $stmt->execute();
  return $stmt->rowCount();
}
function compressImage2($files, $name, $quality, $upDIR)
{
  // die(var_dump($files[$name]['type']));

  $rnd = rand(0000000, 9999999);
  $strip_name = preg_replace("/[^.a-zA-Z0-9]/", "_", $_FILES[$name]['name']);
  $filename = time() . "mail" . $strip_name;
  $destination_url = $upDIR . $filename;
  $thumb_url = 'thumbs/' . $filename;
  $info = getimagesize($files[$name]['tmp_name']);
  if ($info['mime'] == 'image/jpeg')
    $image = imagecreatefromjpeg($files[$name]['tmp_name']);
  elseif ($info['mime'] == 'image/gif')
    $image = imagecreatefromgif($files[$name]['tmp_name']);
  elseif ($info['mime'] == 'image/png')
    $image = imagecreatefrompng($files[$name]['tmp_name']);


  imagejpeg($image, $destination_url, 90);
  imagejpeg($image, $thumb_url, 30);
  $img['upload'] = $destination_url;
  $img['thumb'] = $thumb_url;
  return $img;
}
function decodeDate($date)
{
  $split = explode('-', $date);
  $month = $split[1];
  $day = $split[2];
  $year = $split[0];
  if ($month == 1) {
    $month = "January";
  }
  if ($month == 2) {
    $month = "February";
  }
  if ($month == 3) {
    $month = "March";
  }
  if ($month == 4) {
    $month = "April";
  }
  if ($month == 5) {
    $month = "May";
  }
  if ($month == 6) {
    $month = "June";
  }
  if ($month == 7) {
    $month = "July";
  }
  if ($month == 8) {
    $month = "August";
  }
  if ($month == 9) {
    $month = "September";
  }
  if ($month == 10) {
    $month = "October";
  }
  if ($month == 11) {
    $month = "November";
  }
  if ($month == 12) {
    $month = "December";
  }
  $newDate = $month . ' ' . $day . ', ' . $year;
  return $newDate;
}
function ForumInfo($dbconn, $sess)
{
  $stmt = $dbconn->prepare("SELECT * FROM users WHERE hash_id = :sid");
  $data = [
    ':sid' => $sess
  ];
  $stmt->execute($data);
  $row = $stmt->fetch(PDO::FETCH_BOTH);
  return $row;
}
function previewBody($string, $count)
{
  $original_string = $string;
  $words = explode(' ', $original_string);
  if (count($words) > $count) {
    $words = array_slice($words, 0, $count);
    $string = implode(' ', $words) . "...";
  }
  return strip_tags($string);
}
function say($value)
{
  echo "<p style='color:red'>*" . $value . "</p>";
}

// Database functions
// are given down below

function columnSummation($conn, $column, $table)
{
  $stmt = $conn->prepare("SELECT $column FROM $table");
  $stmt->execute();
  $plus = 0;
  // die(var_dump($row = $stmt->fetch(PDO::FETCH_BOTH)));
  while ($row = $stmt->fetch(PDO::FETCH_BOTH)) {
    $plus += $row[$column];
  }
  // die(var_dump($plus));
  return $plus;
}
function columnPrySummation($conn, $column, $table)
{
  $pry = "primary";
  $stmt = $conn->prepare("SELECT $column FROM $table WHERE category=:pry");

  $stmt->bindParam(":pry", $pry);
  $stmt->execute();
  $plus = 0;
  // die(var_dump($row = $stmt->fetch(PDO::FETCH_BOTH)));
  while ($row = $stmt->fetch(PDO::FETCH_BOTH)) {
    $plus += $row[$column];
  }
  // die(var_dump($plus));
  return $plus;
}
function categoryCount($dbconn, $hid)
{
  $stmt = $dbconn->prepare("SELECT * FROM topic WHERE category=:ti");
  $stmt->bindParam(":ti", $hid);
  $stmt->execute();
  return $stmt->rowCount();
}

function deleteContent($dbconn, $table, $columnWhere)
{

  // die($columnWhere);
  try {

    // $what = getVal($parameters);
    $vall = formatWhere($columnWhere);

    // var_dump($parameters);
    $sql = sprintf(
      'DELETE FROM %s',
      $table
    );
    $sql .= " WHERE " . $vall;


    //die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));

    $stmt->execute($newt);

  } catch (PDOException $e) {
    die($e);
  }

}
function insert($conn, $table, $parameters)
{

  array_pop($parameters);
  // var_dump($parameters);
  $sql = sprintf(
    'INSERT INTO %s (%s) VALUES(%s)',
    $table,
    implode(', ', array_keys($parameters)),
    ':' . implode(',:', array_keys($parameters))
  );
  // //die(var_dump($sql));
  $stmt = $conn->prepare($sql);
  $stmt->execute($parameters);
}
function insertSafe($conn, $table, $parameters)
{
  try {
    // array_pop($parameters);
    // var_dump($parameters);
    $sql = sprintf(
      'INSERT INTO %s (%s) VALUES(%s)',
      $table,
      implode(', ', array_keys($parameters)),
      ':' . implode(',:', array_keys($parameters))
    );
    // //die(var_dump($sql));
    $stmt = $conn->prepare($sql);
    $stmt->execute($parameters);
  } catch (PDOException $e) {
    die($e);
    die("Error: Try again After Some Times");
  }
}
function insertContent($conn, $table, $parameters)
{
  try {

    // var_dump($parameters);
    $sql = sprintf(
      'INSERT INTO %s (%s) VALUES(%s)',
      $table,
      implode(', ', array_keys($parameters)),
      ':' . implode(',:', array_keys($parameters))
    );
    // //die(var_dump($sql));
    $stmt = $conn->prepare($sql);
    $stmt->execute($parameters);
  } catch (PDOException $e) {
    // die($e);
    die("Error: Try again After Some Times");
  }
}

function selectContent($dbconn, $table, $columnWhere)
{
  $vall = formatWhere($columnWhere);
  try {

    // $what = getVal($parameters);

    // var_dump($parameters);
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }

    //die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_BOTH)) {
      $result[] = $row;
    }

    return $result;
  } catch (PDOException $e) {
    die($e);
    die("Error Occured");
  }
}
function selectContentDesc($dbconn, $table, $columnWhere, $order, $limit)
{
  $vall = formatWhere($columnWhere);
  try {

    // $what = getVal($parameters);

    // var_dump($parameters);
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }
    $sql .= " ORDER BY " . $order . " DESC LIMIT " . $limit;

    //die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $result[] = $row;
    }

    return $result;
  } catch (PDOException $e) {
    die($e);
    die("Error Occured");
  }
}
function selectContentAsc($dbconn, $table, $columnWhere, $order, $limit)
{
  $vall = formatWhere($columnWhere);
  try {

    // $what = getVal($parameters);

    // var_dump($parameters);
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }
    $sql .= " ORDER BY " . $order . " ASC LIMIT " . $limit;

    //die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $result[] = $row;
    }

    return $result;
  } catch (PDOException $e) {
    die($e);
    die("Error Occured");
  }
}
function selectTableContent($dbconn, $table, $column, $columnWhere)
{
  $vall = formatWhere($columnWhere);
  $column = implode(',', $column);
  try {

    // $what = getVal($parameters);

    // var_dump($parameters);
    $sql = sprintf(
      'SELECT %s FROM %s',
      $column,
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }

    // die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $result[] = $row;
    }

    return $result;
  } catch (PDOException $e) {
    die("Error Occured");
  }
}
function selectTableContent2($dbconn, $table, $column, $columnWhere)
{
  $vall = formatWhere($columnWhere);
  $column = implode(',', $column);
  try {

    // $what = getVal($parameters);

    // var_dump($parameters);
    $sql = sprintf(
      'SELECT %s FROM %s',
      $column,
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }

    // die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    // $result = [];
    $row = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);




    return $row;
  } catch (PDOException $e) {
    die($e);
  }
}
function selectContentDescPaginationpage($dbconn, $table, $columnWhere, $orderByColumn, $offset, $limit)
{
  try{
  $vall = formatWhere($columnWhere);
  // Construct the SQL query
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );


  // Check if column conditions are provided
  if (count($columnWhere) > 0) {
    $sql .= " WHERE " . $vall;
  }

  $sql .= " ORDER BY " . $orderByColumn . " DESC LIMIT " . $offset . ", " . $limit;

  // Prepare the statement
  $stmt = $dbconn->prepare($sql);

  // Execute the statement
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

  // Fetch the results
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  return $results;
  }catch(PDOException $e){
    die($e);
  }
}

function selectContentDescPagination($dbconn, $table, $columnWhere, $order, $offset, $limit)
{
  $vall = formatWhere($columnWhere);
  try {
    // $what = getVal($parameters);
    // var_dump($parameters);
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );
    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }
    $sql .= " ORDER BY " . $order . " DESC LIMIT " . $offset . ", " . $limit;
    //die(var_dump($sql));
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }
    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_BOTH)) {
      $result[] = $row;
    }
    return $result;
  } catch (PDOException $e) {
    die($e);
    die("Error Occured");
  }
}

function totalCount($conn, $table)
{
  $stmt = $conn->prepare("SELECT * FROM $table");
  $stmt->execute();
  return $stmt->rowCount();
}
function totalCountDev($dbconn, $table, $columnWhere = [])
{
  $vall = formatWhere($columnWhere);

    // Construct the SQL query
    $sql = sprintf(
      'SELECT * FROM %s',
      $table
    );

    if (count($columnWhere) > 0) {
      $sql .= " WHERE " . $vall;
    }
    $stmt = $dbconn->prepare($sql);
    $newt = $columnWhere;
    // die(var_dump($newt));
    if (count($columnWhere) > 0) {
      $stmt->execute($newt);
    } else {
      $stmt->execute();
    }

    // Return the row count
    return $stmt->rowCount();
}

function totalPryCount($conn, $table)
{
  $pry = "primary";
  $stmt = $conn->prepare("SELECT * FROM $table WHERE category=:pry");
  $stmt->bindParam(":pry", $pry);
  $stmt->execute();
  return $stmt->rowCount();
}

function totalCategoryCount($conn, $table, $column, $value)
{
  $stmt = $conn->prepare("SELECT * FROM $table WHERE $column=:value");
  $stmt->bindParam(':value', $value);
  $stmt->execute();
  return $stmt->rowCount();
}

function updateContent($dbconn, $table, $parameters, $columnWhere)
{
  try {



    // array_pop($parameters);
    $what = formatParam($parameters);
    $columnWhere2 = formatWhereParam($columnWhere);
    $vall = formatPutWhere($columnWhere);

    // var_dump($parameters);
    $sql = sprintf(
      'UPDATE %s SET %s',
      $table,
      $what
    );
    $sql .= " WHERE " . $vall;
    // var_dump($sql);
    $stmt = $dbconn->prepare($sql);
    $newt = $parameters + $columnWhere2;
    // die(var_dump($newt));
    $stmt->execute($newt);
  } catch (PDOException $e) {
    if (isset($_SESSION['debug'])) {
      die($e);
    } else {
      die("Error: Try again After Some Times");
    }
  }
}

function formatParam($param)
{
  $result = [];
  foreach ($param as $col => $val) {
    $result[] = "$col = :$col";
  }
  $new = implode(', ', $result);
  return $new;
}
function formatWhereParam($param)
{
  $result = [];
  foreach ($param as $col => $val) {
    $cola = $col . "a";
    $result[$cola] = $val;
  }
  // $new = implode(', ', $result);
  return $result;
}
function formatWhere($param)
{
  $result = [];
  foreach ($param as $col => $val) {
    $result[] = "$col = :$col";
  }
  $new = implode(' AND ', $result);
  return $new;
}
function formatPutWhere($param)
{
  $result = [];
  foreach ($param as $col => $val) {
    $result[] = "$col = :$col" . "a";
  }
  $new = implode(' AND ', $result);
  return $new;
}







?>
