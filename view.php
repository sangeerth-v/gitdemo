<html>
    <head>
        <body>
            <table border="1" align="center">
                <tr>
                    <th>id</th>
                    <th>touristspot</th>
                    <th>districtname</th>
                    <th>statename</th>
<?php
$conn=mysqli_connect("localhost","root","");
$db=mysqli_select_db($conn,"india");
$sql="SELECT `tid`, `touristspot`, `disname`,`statename` FROM `tourist_spot` INNER JOIN district ON tourist_spot.fkdisid=district.disid INNER JOIN state ON district.fkstate_id=state.state_id;";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($result))
{
   ?><tr>
    <td> <?php echo $row['tid']?></td>
    <td> <?php echo $row['touristspot']?></td>
   <td> <?php echo $row['disname']?></td>
  
    <td> <?php echo $row['statename']?></td>
    </tr>
    
<?php
}?>
</table>
</body>
</head>
</html>