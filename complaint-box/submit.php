<?php

$file = "complaints.json";

$name = $_POST["name"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$address = $_POST["address"];
$category = $_POST["category"];
$subject = $_POST["subject"];
$complaint = $_POST["complaint"];

$data = json_decode(file_get_contents($file), true);

if (!$data) {
    $data = [];
}

$newComplaint = [
    "id" => count($data) + 1,
    "name" => $name,
    "email" => $email,
    "phone" => $phone,
    "address" => $address,
    "category" => $category,
    "subject" => $subject,
    "complaint" => $complaint,
    "date" => date("d-m-Y H:i:s")
];

$data[] = $newComplaint;

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// Redirect with success message
header("Location: index.php?success=1");
exit();

?>