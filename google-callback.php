<?php

require 'config.php';

if (isset($_GET['code'])) {
    // For google/apiclient v1.x, use authenticate() / getAccessToken()
    try {
        $client->authenticate($_GET['code']);
    } catch (Google_Auth_Exception $e) {
        die(
            'Google authentication failed: ' .
            htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
        );
    }
    $token = $client->getAccessToken();
    $client->setAccessToken($token);

    $google_service = new Google_Service_Oauth2($client);
    $data = $google_service->userinfo->get();

    $email = $data->email;
    $name  = $data->name;
    $picture = $data->picture;
    $google_id = $data->id;

    // insert data into database
    $conn = new mysqli("localhost", "root", "", "google");

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM users1 WHERE google_id = ?");
    if (!$stmt) {
        die("Prepare failed (SELECT): " . $conn->error);
    }
    $stmt->bind_param("s", $google_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows == 0) {
        $stmt->close();

        $stmt = $conn->prepare(
            "INSERT INTO users1 (google_id, name, email, picture) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            die("Prepare failed (INSERT): " . $conn->error);
        }

        $stmt->bind_param("ssss", $google_id, $name, $email, $picture);
        $stmt->execute();
    }

    $stmt->close();
    $conn->close();

    // Simple confirmation output
    echo 'Login successful. Welcome, ' .
        htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!';
}