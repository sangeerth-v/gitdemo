<html>
    <head>
        <body>
            <table border="1">
                <tr>
                    <th>slno</th>
                    <th>name</th>
                    <th>address</th>
                    <th>contact</th>
                    <th>email</th>
                    <th>course_studying</th>
                    <th>details</th>
                    <th>year</th>
                    <th>remark</th>
                    <th>enquiry</th>
                    <th>platform</th>
                    <th>placement</th>
                    <th>remarks</th>
</tr>
<?php
$conn=mysqli_connect("localhost","root","");
$db=mysqli_select_db($conn,"studentform");
$sql="select * from form";
$result=mysqli_query($conn,$sql);
while
($row=mysqli_fetch_array($result))
{
    ?>
    <tr>
        <td><?php echo $row['sl_no'];?></td>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['address'];?></td>
        <td><?php echo $row['contact'];?></td>
        <td><?php echo $row['email'];?></td>
        <td><?php echo $row['course_studying'];?></td>
        <td><?php echo $row['details'];?></td>
        <td><?php echo $row['year'];?></td>
        <td><?php echo $row['remark'];?></td>
        <td><?php echo $row['enquiry'];?></td>
        <td><?php echo $row['platform'];?></td>
        <td><?php echo $row['placement'];?></td>
        <td><?php echo $row['remarks'];?></td>
</tr>
<?php

}
?>
</form>
</body>
</html>