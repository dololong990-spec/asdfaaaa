<?php

function post_acc($url, $fields)
{
    $ch = curl_init();                       
    $authorization = "Authorization: Bearer 8edf0558cfb7daeab238eb139f8d4cb5c90339ae622e4157ebe2e1e66d1bf3dd";                                    
    curl_setopt($ch, CURLOPT_URL, $url);                                
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);             
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);              
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);                
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);   
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded','accept: application/json' , $authorization ));  
    curl_setopt($ch, CURLOPT_POST, true);                              
    $response = curl_exec($ch);
    curl_close ($ch);
    return $response;
}
function get_acc($url)
{
    $ch = curl_init();                       
    $authorization = "Authorization: Bearer 8edf0558cfb7daeab238eb139f8d4cb5c90339ae622e4157ebe2e1e66d1bf3dd";                                    
    curl_setopt($ch, CURLOPT_URL, $url);                                
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);             
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);              
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);       
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('accept: application/json' , $authorization ));  
    curl_setopt($ch, CURLOPT_POST, true);                              
    $response = curl_exec($ch);
    curl_close ($ch);
    return $response;
}
function real_get_acc($url)
{
    $ch = curl_init();                       
    $authorization = "Authorization: Bearer 8edf0558cfb7daeab238eb139f8d4cb5c90339ae622e4157ebe2e1e66d1bf3dd";                                    
    curl_setopt($ch, CURLOPT_URL, $url);                                
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);             
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);              
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);       
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded','accept: application/json' , $authorization ));  
    curl_setopt($ch, CURLOPT_POST, false);                              
    $response = curl_exec($ch);
    curl_close ($ch);
    return $response;
}