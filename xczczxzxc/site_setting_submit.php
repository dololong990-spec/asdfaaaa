<?php
include_once("/var/www/toto/_/common.php");
sql_query("
UPDATE site_setting SET
site_name = '{$site_name}',
line_notice = '{$line_notice}',
kakaotalk_id = '{$kakaotalk_id}',
telegram_id = '{$telegram_id}',
telegram_notice_id = '{$telegram_notice_id}',
min_dep='{$min_dep}',
min_dep_val = '{$min_dep_val}',
min_with = '{$min_with}',
min_with_val = '{$min_with_val}',
daily_max_with_cnt = '{$daily_max_with_cnt}',
daily_max_with_amt = '{$daily_max_with_amt}',
max_with_per_cnt = '{$max_with_per_cnt}',
with_between = '{$with_between}',
reg_point = '{$reg_point}',
s_time = '{$s_time}',
e_time = '{$e_time}',
bonus = '{$bonus}'
");
alert("수정완료","/xczczxzxc/site_setting.php");