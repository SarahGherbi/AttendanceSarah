<?php
require "db_connect.php";

// Fetch students
$students = $conn->query("SELECT * FROM students ORDER BY last_name");

// Build HTML rows
$output = "";

while ($s = $students->fetch_assoc()) {

    $output .= "
    <tr>
        <td>{$s['last_name']}</td>
        <td>{$s['first_name']}</td>
        <td class='session'></td>
        <td class='session'></td>
        <td class='session'></td>
        <td class='session'></td>
        <td class='session'></td>
        <td class='session'></td>

        <td class='participation'></td>
        <td class='participation'></td>
        <td class='participation'></td>
        <td class='participation'></td>
        <td class='participation'></td>
        <td class='participation'></td>

        <td class='abs'></td>
        <td class='par'></td>
        <td class='msg'></td>
    </tr>";
}

echo $output;
?>
