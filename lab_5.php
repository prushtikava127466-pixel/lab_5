<?php

$days = array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday");


$months = array(
    "January"=>31,
    "February"=>28,
    "March"=>31,
    "April"=>30,
    "May"=>31,
    "June"=>30,
    "July"=>31,
    "August"=>31,
    "September"=>30,
    "October"=>31,
    "November"=>30,
    "December"=>31
);

$laptop = array(
    array("Company"=>"Lenovo","Model"=>"IdeaPad","Price"=>50000),
    array("Company"=>"Acer","Model"=>"Aspire 5","Price"=>48000)
);

echo "<pre>";
print_r($days);
print_r($months);
print_r($laptop);
?>