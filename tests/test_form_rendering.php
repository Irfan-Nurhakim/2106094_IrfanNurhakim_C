<?php

function test_form_rendering() {
    $html = file_get_contents(__DIR__ . '/../index.php');
    $dom = new DOMDocument();

    // Suppress warnings due to HTML5 tags
    libxml_use_internal_errors(true);
    $dom->loadHTML($html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    // Check Title
    $title = $dom->getElementsByTagName('title')->item(0)->nodeValue;
    assert($title === "Form Booking Antrean Meja Makan", "Title should be 'Form Booking Antrean Meja Makan'");

    // Check Heading
    $heading = $dom->getElementsByTagName('h1')->item(0)->nodeValue;
    assert($heading === "FORM BOOKING ANTRIAN MEJA MAKAN", "Heading should be 'FORM BOOKING ANTRIAN MEJA MAKAN'");

    // Check Form
    $form = $dom->getElementsByTagName('form')->item(0);
    assert($form->getAttribute('method') === 'post', "Form method should be 'post'");
    assert($form->getAttribute('action') === 'proses_input.php', "Form action should be 'proses_input.php'");

    // Check Username Input
    $username = $xpath->query('//input[@name="username"]')->item(0);
    assert($username->getAttribute('type') === 'text', "Username type should be 'text'");
    assert($username->getAttribute('id') === 'username', "Username id should be 'username'");
    assert($username->getAttribute('maxlength') === '20', "Username maxlength should be '20'");
    assert($username->hasAttribute('required'), "Username should be required");

    // Check Password Input
    $password = $xpath->query('//input[@name="password"]')->item(0);
    assert($password->getAttribute('type') === 'password', "Password type should be 'password'");
    assert($password->getAttribute('id') === 'password', "Password id should be 'password'");
    assert($password->getAttribute('maxlength') === '20', "Password maxlength should be '20'");
    assert($password->hasAttribute('required'), "Password should be required");

    // Check No Meja Input
    $noMeja = $xpath->query('//input[@name="noMeja"]')->item(0);
    assert($noMeja->getAttribute('type') === 'number', "No Meja type should be 'number'");
    assert($noMeja->getAttribute('id') === 'noMeja', "No Meja id should be 'noMeja'");
    assert($noMeja->hasAttribute('required'), "No Meja should be required");

    // Check Jenis Kelamin Select
    $jenisKelamin = $xpath->query('//select[@name="jenisKelamin"]')->item(0);
    assert($jenisKelamin !== null, "Jenis Kelamin select should exist");
    $options = $xpath->query('.//option', $jenisKelamin);
    assert($options->length === 2, "There should be 2 options for Jenis Kelamin");
    assert($options->item(0)->getAttribute('value') === 'Pria', "First option value should be 'Pria'");
    assert($options->item(1)->getAttribute('value') === 'Wanita', "Second option value should be 'Wanita'");

    // Check Tanggal Booking Input
    $tanggalBooking = $xpath->query('//input[@name="tanggalBooking"]')->item(0);
    assert($tanggalBooking->getAttribute('type') === 'date', "Tanggal Booking type should be 'date'");
    assert($tanggalBooking->getAttribute('id') === 'tanggalBooking', "Tanggal Booking id should be 'tanggalBooking'");
    assert($tanggalBooking->hasAttribute('required'), "Tanggal Booking should be required");

    // Check Submit Button
    $submitBtn = $xpath->query('//button[@type="submit"]')->item(0);
    assert($submitBtn !== null, "Submit button should exist");
    assert($submitBtn->getAttribute('id') === 'btn-kirim', "Submit button id should be 'btn-kirim'");
    assert(trim($submitBtn->nodeValue) === 'Booking Antrean', "Submit button text should be 'Booking Antrean'");

    echo "All PHP rendering tests passed!\n";
}

try {
    test_form_rendering();
} catch (Exception $e) {
    echo "Test failed: " . $e->getMessage() . "\n";
    exit(1);
} catch (Error $e) {
    echo "Test error: " . $e->getMessage() . "\n";
    exit(1);
}
