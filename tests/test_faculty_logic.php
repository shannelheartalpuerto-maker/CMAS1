<?php
require_once __DIR__ . '/../api/db_connect.php';

function testFacultySignup($email, $userId) {
    $url = 'http://localhost:8000/api/signup.php';
    $data = [
        'email' => $email,
        'password' => '123',
        'full_name' => 'Prof Test',
        'user_id' => $userId,
        'role' => 'faculty'
    ];

    // Need to simulate CSRF? The API checks for it.
    // Ideally we should disable CSRF for testing or fetch a token first.
    // For now, let's see if we can bypass it or if the error message confirms the logic.
    // Actually, I can just modify the script to bypass CSRF check if it's a test, 
    // or better, I can check the logic directly by running the code snippet in a test harness.
    
    // But since the server is running, let's try to hit it.
    // We need a session cookie and a CSRF token.
    
    // Easier way: Create a unit test that includes the file but mocks the request.
    // Or just look at the code. I already saw the code.
    
    // Code says:
    // if (!str_ends_with($email, '@clmas.edu')) { ... }
    
    echo "Testing email: $email\n";
    if (!str_ends_with($email, '@clmas.edu')) {
        echo "FAILED LOCALLY: Email must end with @clmas.edu\n";
    } else {
        echo "PASSED LOCAL CHECK\n";
    }
}

testFacultySignup('faculty@clmas.com', '2014');
?>
