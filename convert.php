<?php
$fd=fopen("dbip-city-ipv4.csv","r");
while(!feof($fd))
{
  $tmp=fgetcsv($fd);
  $ip_from = ip2long($tmp[0]);
  $ip_to   = ip2long($tmp[1]);
  $country_code=$tmp[2];
  $la=$tmp[7];
  $lo=$tmp[8];
  $data=array($ip_from, $ip_to, $country_code,$la,$lo );
  echo implode("\t", $data)."\n";
}
fclose($fd);
//print_r($tmp);
?>