<!DOCTYPE html>
<head>
    <title>Online Complaint Box</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Online Complaint Box</h1>
    <p>Please fill out the form below to submit your complaint.</p>

<?php
if(isset($_GET["success"]))
{
?>
<div class="success" id="successMessage">
    Complaint submitted successfully!
</div>

<script>
setTimeout(function(){
    document.getElementById("successMessage").style.display = "none";
    window.history.replaceState({}, document.title, "index.php");
},3000);
</script>



<?php
}
?>

    <form action="submit.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <label>Complaint Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option>Internet</option>
            <option>Water</option>
            <option>Electricity</option>
            <option>Cleanliness</option>
            <option>Staff</option>
            <option>Other</option>
        </select>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Complaint</label>
        <textarea name="complaint" rows="5" required></textarea>

        <button type="submit">Submit Complaint</button>
        <button type="reset">Reset</button>

    </form>

    <h2>Submitted Complaints</h2>

    <table id="complaintTable">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Category</th>
            <th>Subject</th>
            <th>Complaint</th>
            <th>Date</th>
        </tr>

       <?php



$file = "complaints.json";

if(file_exists($file))
{
    $data = json_decode(file_get_contents($file), true);

    if(!empty($data))
    {
        foreach($data as $row)
        {
?>

<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["name"]; ?></td>
    <td><?php echo $row["phone"]; ?></td>
    <td><?php echo $row["category"]; ?></td>
    <td><?php echo $row["subject"]; ?></td>
    <td><?php echo $row["complaint"]; ?></td>
    <td><?php echo $row["date"]; ?></td>
</tr>

<?php
        }
    }
    else
    {
?>

<tr>
    <td colspan="7">No complaints submitted yet.</td>
</tr>

<?php
    }
}
?>

    </table>

</div>

<script src="script.js"></script>

</body>
</html>