<?php
session_start();
?>

<html>
<body>

    <h2 align="center">Student Biodata</h2>
    
    <table border="1" cellpadding="10" align="center">
        
    <tr>
        <td>Name</td>
        <td><?php echo $_SESSION["name"]; ?></td>
    </tr>

    <tr>
        <td>Matric No</td>
        <td><?php echo $_SESSION["matric"]; ?></td>
    </tr>

    <tr>
        <td>Class</td>
        <td><?php echo $_SESSION["class"]; ?></td>
    </tr>

    <tr>
        <td>Phone No</td>
        <td><?php echo $_SESSION["phone"]; ?></td>
    </tr>

    <tr>
        <td>Email</td>
        <td><?php echo $_SESSION["email"]; ?></td>
    </tr>

</table>

</body>
</html>