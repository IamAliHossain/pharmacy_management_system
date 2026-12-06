<?php

session_start();

include_once "config.php";
$connection = mysqli_connect( DB_HOST, DB_USER, DB_PASSWORD, DB_NAME );
if ( !$connection ) {
    echo mysqli_error( $connection );
    throw new Exception( "Database cannot Connect" );
}
$action = $_REQUEST['action'] ?? '';

if ( 'login' == $action ) {
    $email = $_REQUEST['email'] ?? '';
    $password = $_REQUEST['password'] ?? '';
    $role = $_REQUEST['role'] ?? '';

    if ( $email && $password && in_array( $role, array( 'admins', 'managers', 'pharmacists', 'salesmans' ), true ) ) {
        $stmt = mysqli_prepare( $connection, "SELECT * FROM {$role} WHERE email=?" );
        mysqli_stmt_bind_param( $stmt, 's', $email );
        mysqli_stmt_execute( $stmt );
        $result = mysqli_stmt_get_result( $stmt );

        if ( $data = mysqli_fetch_assoc( $result ) ) {
            $_passsword = $data['password'] ?? '';
            $_email = $data['email'] ?? '';
            $_id = $data['id'] ?? '';
            $_role = $data['role'] ?? '';

            if ( password_verify( $password, $_passsword ) ) {
                $_SESSION['role'] = $_role;
                $_SESSION['id'] = $_id;
                header( "location:index.php" );
                die();
            }
        } else {
            header( "location:login.php?error" );
        }

    }
}
