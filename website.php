<html>

<head>
<title>Super Web Site</title>
<style>
p {
  color: red;
  font-size: 36pt;
  text-align: center;
}
</style>
</head>

<body>

<p>
This is a <blink>Super</blink> Web Site.<br/>
<img src="http://2.bp.blogspot.com/_ky1bf81QrMw/S-93exkNomI/AAAAAAAAAhA/cGOfJqELcYY/s1600/Over_the_rainbow.gif">
</p>

<?php
mysql_connect('localhost', 'root', '');
mysql_select_db('test');
$result = mysql_query('select * from calendar order by `when` asc');
while( $row = mysql_fetch_array($result)){
    echo $row['when'];
    echo " ";
    echo $row['event'];
    echo " ";
    echo $row['type'];
    ?>
    <br>
    <?php
}
?>

The current time is <?php echo date('H:i:s') ?> thanks.

<a href=http://localhost/phpMyEdit-5.7.1/calendar.php>admin</a>

<?php
include('phpMyEdit-5.7.1/calendar.php');
?>

</body>
</html>
