<?php
$name=$_POST['s_name'];
$address=$_POST['address'];
$contact=$_POST['contact'];
$email=$_POST['email'];
$course=$_POST['course_studying'];
$details=$_POST['details'];
$year=$_POST['year'];
$remark=$_POST['remark'];
$enquiry=$_POST['enquiry'];
$platform=$_POST['platform'];
$placement=$_POST['placement'];
$remarks=$_POST['remarks'];
$conn=mysqli_connect("localhost","root","");
$db=mysqli_select_db($conn,"studentform");
$sql="INSERT INTO form(name,address,contact,email,course_studying,details,year,remark,enquiry,platform,placement,remarks) VALUES ('$name','$address','$contact','$email','$course','$details','$year','$remark','$enquiry','$platform','$placement','$remarks')";
if(mysqli_query($conn,$sql))
{
    echo "data saved";
}
else{
    echo "data failed";
}
?>
<html>
<html lang="en">
<head>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f7f8;
      padding: 40px;
    }
    .report-card {
      max-width: 800px;
      margin: auto;
      background: #ffffff; 
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 12px;
      padding: 30px 40px;
    }
    h2 {
      text-align: center;
      color:rgb(249, 251, 252);
      margin-bottom: 20px;
    }
    .info {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
    }
    .info div {
      width: 45%;
      line-height: 1.8;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 25px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color:rgb(250, 252, 253);
      color: #fff;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .total, .percentage {
      font-weight: 600;
      background: #ecf0f1;
    }
    .remarks {
      padding: 10px 15px;
      background: #eafaf1;
      border-left: 4px solid #2ecc71;
      font-style: italic;
      color:rgb(251, 251, 252);
    }
    .footer {
      margin-top: 30px;
      text-align: right;
      font-size: 14px;
      color: #888;
    }
  </style>
</head>
<div class="report-card">
        <body>

                    <p align="right"><font size="5"><b>Glinjos Innovation</b></p>
                    <p align="right"><font size="2">SOFTWARE SOLUTION LLP</p><br>
                    <p align="center"><font size="3">STUDENT INFORMATION FORM</p><br>
                    <p align="left"><font size="3">personal information</p><br>
                    <table border="1">
                    <tr><td>Name & Reg No</td><td><input type="text"></td></tr>
                    <tr><td>address</td><td><input type="text"></td></tr>
                    <tr><td>contact number</td><td><input type="text"></td></tr>
                    <tr><td>Email</td><td><input type="text"></td></tr>
                </table>
                <p align="left"<font size="3">academic information</p><br>
                <table border="1">
                    <tr><td>course studying</td><td><input type="text"></td></tr>
                    <tr><td>instruction details:</td><td><input type="text"></td></tr>
                    <tr><td>year of study</td><td><input type="text"></td></tr>
                    <tr><td>remarks</td><td><input type="text"></td></tr>
                </table>
                   <p align="left"<font size="3">enquiry details</p><br>
                <table border="1" bgcolor="white">
                    <tr><td>purpose of enquiry</td><td><input type="text"></td></tr>
                    <tr><td>course/platform</td><td><input type="text"></td></tr>
                    <tr><td>need placement assistance?</td><td><input type="text"></td></tr>
                    <tr><td>remarks</td><td><input type="text"></td></tr>
                </table>
               
</form>
</body>
</html>