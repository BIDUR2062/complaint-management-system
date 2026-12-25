
<?php

$serverName = "DESKTOP-69J7G7I";

$connectionOptions = [
    "Database" => "ComplaintManagementDB",
    "CharacterSet" => "UTF-8",
    "TrustServerCertificate" => true
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

?>
