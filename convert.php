<?php
function convert_datetime($string)
{

  $string=str_replace('[','',$string);
  $string=str_replace(']','',$string);
  $string=str_replace('/','-',$string);
  $pos=strpos($string,':');
  $from=array( "January", "Jan", "February","Feb", "March", "Mar", "April", "Apr", "May", "June", "Jun","July", "Jul", "August", "Aug", "September", "Sep", "October", "Oct", "November", "Nov", "December", "Dec");
  $to=array("01", "01", "02", "02","03", "03", "04", "04", "05",  "06", "06", "07", "07","08", "08", "09", "09", "10", "10", "11", "11", "12", "12");
  $string=str_replace($from,$to,$string);
  $pos=strpos($string,':');
  $date=substr($string,0,$pos);
  $tmp=explode("-",$date);
  $day=$tmp[0];
  $tmp[0]=$tmp[2];
  $tmp[2]=$day;
  $date=implode("-",$tmp);
  $time=substr($string,$pos+1);
  return "$date $time";
}

function convert_log_string($string)
{
  $error=0; 
  $user_agent="";
  $http_referer="";
  $http_version="";
  if (strpos($string,' ')===false) return false;
  $tmp=explode('"',$string);
  
  if (strpos($tmp[0],' ')===false) return false;
  if (strpos($tmp[1],' ')===false) return false;
  if (strpos($tmp[2],' ')===false) return false;
  $q1=explode(" ",$tmp[0]);
  $q2=explode(" ",$tmp[1]);
  $q3=explode(" ",trim($tmp[2]));

  $remote_addr= $q1[0];
  $client=$q1[1];
  $remote_user=$q1[2];
  $time_local=convert_datetime($q1[3]);

  $method=$q2[0];
  $url=$q2[1];
  if (isset($q2[2])) $http_version=$q2[2]; else $error++;

  $http_status=$q3[0];
  $bytes=$q3[1];

  if (isset($tmp[5])) $user_agent=$tmp[5]; else $error++;
  if (isset($tmp[3])) $http_referer=$tmp[3]; else $error++;

  $data=array($remote_addr, $client, $remote_user, $time_local, $method, $url, $http_status, $bytes);
  
  return $data;
}

function parse_log_file($filename)
{
  $fd=fopen($filename, "r");

  while(!feof($fd))
  {
    $row=fgets($fd,100000);
    $data=convert_log_string(trim($row));
    if ($data==false)
      fwrite(STDERR, $row);
    else  
      echo implode("\t",$data)."\n";

  }
  fclose($fd);
}



if (count($argv)>=2)
{
  $filename=$argv[1];
  if (file_exists($filename)) parse_log_file($filename);
}




?>