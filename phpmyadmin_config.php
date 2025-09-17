<?php
$cfg['Servers'] = [];

$i = 1;
$cfg['Servers'][$i]['host'] = 'mysql_master';
$cfg['Servers'][$i]['port'] = '3306';
$cfg['Servers'][$i]['verbose'] = 'Master DB';
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = '123';