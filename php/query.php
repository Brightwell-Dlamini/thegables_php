<?php
error_reporting(E_ALL);
session_start();
include_once '../php/db.php';
date_default_timezone_set("Africa/Mbabane");

$action = $_GET['f'];

//checking the function 
switch ($action) {

    case 'contact_us':
        contact_us();

        break;

    case 'login':
        login();

        break;

    case 'update_mission':
        update_mission();

        break;

    case 'update_carousel':
        update_carousel();

        break;

    case 'f_image':
        f_image();

        break;

    case 'add_tenant':
        add_tenant();

        break;

    case 'admission':
        admission();

        break;

    case 'save_story':
        save_story();

        break;

    case 'add_ad_doc':
        add_ad_doc();

        break;

    case 'add_p_doc':
        add_p_doc();

        break;

    case 'delete_story':
        delete_story();

        break;

    case 'delete_ad_doc':
        delete_ad_doc();

        break;

    case 'delete_p_doc':
        delete_p_doc();

        break;

    case 'delete_staff':
        delete_staff();

        break;

    case 'logout':
        logout();

        break;

    case 'gallery':
        gallery();

        break;

    case 'add_staff':
        add_staff();

        break;

    case 'update_intro':
        update_intro();

        break;
    case 'update_faq':
        update_faq();

        break;
}

// Creating a login session
function login()
{
    global $conn;
    extract($_POST);
    $session_id = session_id();
    $username = mysqli_real_escape_string($conn, $username);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND pass='$password'";
    $log = $conn->query($sql);
    $logrow = $log->fetch_assoc();

    if (mysqli_num_rows($log) > 0) {

        $time = date("y-m-d H:i:s");
        $_SESSION['admin'] = $session_id . $time;

        $conn->query("UPDATE admin SET last_login='{$time}', session_id='{$session_id}' WHERE id='{$logrow['id']}'");

        $del = $conn->query("DELETE FROM login WHERE session_id='{$session_id}'");

        $_SESSION['resp'] = "welcome";
        echo '<script> window.location.href = "../admin" </script>';
    } else {

        $_SESSION['resp'] = "wrong_pw";



        $check = $conn->query("SELECT COUNT(id) AS exist FROM login WHERE session_id='{$session_id}'")->fetch_assoc()['exist'];

        if ($check > 0) {

            $_SESSION['count'] = $_SESSION['count'] + 1;
            if ($_SESSION['count'] < 3) {
                echo '<script> window.location.href = "../login" </script>';
            } else {

                $_SESSION['resp'] = "blocked";

                $duration = time() + (86400 * 30);
                if (!isset($_COOKIE['blocked'])) :
                    setcookie("blocked", 1, $duration, "/");
                endif;
                echo '<script> window.location.href = "../login" </script>';
            }
        } else {

            $start = $conn->query("INSERT INTO login SET session_id='{$session_id}'");

            echo '<script> window.location.href = "../login" </script>';
        }
    }
    $conn->close();
}
//function for contact us form
function contact_us()
{
    extract($_POST);
    global $conn;

    $fullname = mysqli_real_escape_string($conn, $fullname);
    $subject = mysqli_real_escape_string($conn, $subject);
    $email = mysqli_real_escape_string($conn, $email);
    $message = mysqli_real_escape_string($conn, $message);

    $secret = "6LfwiXQlAAAAADnAIekkzMpHxuEAS1iyACfNKCIu";
    $response = $_POST['g-recaptcha-response'];
    $remoteip = $_SERVER['REMOTE_ADDR'];
    $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip";
    $data = file_get_contents($url);
    $row = json_decode($data, true);

    if ($row['success'] == "true") {

        $save = $conn->query("INSERT INTO contact_us SET fullname='{$fullname}', subject='{$subject}',email='{$email}',message='{$message}'");

        if ($save) {

            require '../PHPMail/send_email.php';

            $msg = file_get_contents("../PHPMail/html/contact_email.html");
            $replace = array(
                "{{NAME}}" => $fullname, "{{BODY}}" => $message, "{{EMAIL}}" => $email

            );
            foreach ($replace as $key[] => $value[]); {

                $msg = str_replace($key, $value, $msg);
            }



            sendmail($email, $subject, $msg, '../assets/images/trans-logo.png');



            echo '<script> window.location.href ="../contact" </script>';
        } else {

            $_SESSION['resp'] = "message_failed";
            echo '<script> window.location.href ="../contact" </script>';
        }
    } else {

        $_SESSION['resp'] = "verify";
        echo '<script> window.location.href ="../contact" </script>';
    }
    $conn->close();
}
// update and add story

function save_story()
{
    extract($_POST);
    global $conn;


    $title = mysqli_real_escape_string($conn, $title);
    $description = mysqli_real_escape_string($conn, $description);

    $photo = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "../img/blog/" . $photo;



    if (isset($id)) {


        if ($_FILES['image']['size'] === 0 || $_FILES['image']['tmp_name'] === "none") {
            $update = $conn->query("UPDATE  blog SET title ='{$title}', description='{$description}' WHERE id='$id'");

            $_SESSION['resp'] = "updated";

            echo '<script> window.location.href = "../" </script>';
        } else {


            $update = $conn->query("UPDATE  blog SET title ='{$title}', image='{$photo}', description='{$description}' WHERE id='$id'");

            if ($update) {

                (move_uploaded_file($tempname, $folder));

                $_SESSION['resp'] = "updated";

                echo '<script> window.location.href = "../" </script>';
            }
        }
    } else {

        if ($_FILES["image"]["size"] > 500000) {

            $_SESSION['resp'] = "too_big";
            echo '<script> window.location.href = "../admin" </script>';
        } else {

            $insert = $conn->query("INSERT INTO  blog SET title ='{$title}', image='{$photo}', description='{$description}'");
        }

        if ($insert) {
            (move_uploaded_file($tempname, $folder));
            $_SESSION['resp'] = "added";
            echo '<script> window.location.href = "../" </script>';
        }
    }
    $conn->close();
}

//function membership
function membership()
{
    extract($_POST);
    global $conn;

    $phone = mysqli_real_escape_string($conn, $phone);
    $first_name = mysqli_real_escape_string($conn, $first_name);
    $last_name = mysqli_real_escape_string($conn, $last_name);
    $email = mysqli_real_escape_string($conn, $email);
    $message = mysqli_real_escape_string($conn, $message);

    $check = $conn->query("SELECT COUNT(id) AS exist FROM members WHERE phone='{$phone}' OR email='{$email}'")->fetch_assoc()['exist'];

    if ($check > 0) {

        $_SESSION['resp'] = "already_joined";
        echo '<script> window.location.href = "../membership" </script>';
    } else {

        $secret = "6LfwiXQlAAAAADnAIekkzMpHxuEAS1iyACfNKCIu";
        $response = $_POST['g-recaptcha-response'];
        $remoteip = $_SERVER['REMOTE_ADDR'];
        $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip";
        $data = file_get_contents($url);
        $row = json_decode($data, true);

        if ($row['success'] == "true") {

            $join = $conn->query("INSERT INTO members SET first_name ='{$first_name}', last_name='{$last_name}', email='{$email}', phone='{$phone}', message='{$message}'");

            if ($join) {

                $_SESSION['resp'] = "Joined";
                $_SESSION['first_name'] = $first_name;

                require '../PHPMail/send_email.php';

                $msg = file_get_contents("../PHPMail/html/welcome_email.html");
                $replace = array(
                    "{{NAME}}" => $first_name,

                );
                foreach ($replace as $key[] => $value[]); {

                    $msg = str_replace($key, $value, $msg);
                }

                sendmail($email, 'Welcome to the TransSwati community', $msg, '');

                $_SESSION['resp'] = "joined";
                echo '<script> window.location.href = "../membership" </script>';
            } else {
                $_SESSION['resp'] = "join_failed";
                echo '<script> window.location.href = "../membership" </script>';
            }
        } else {
            $_SESSION['resp'] = "verify";
            echo '<script> window.location.href = "../membership" </script>';
        }
    }
    $conn->close();
}
//function activities
function add_tenant()
{
    extract($_POST);
    global $conn;


    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);
    $store_number = mysqli_real_escape_string($conn, $store_number);
    $category = mysqli_real_escape_string($conn, $category);
    $contact = mysqli_real_escape_string($conn, $contact);
    $email = mysqli_real_escape_string($conn, $email);

    $logo = $_FILES["logo"]["name"];
    $tempname = $_FILES["logo"]["tmp_name"];
    $folder = "../img/logos/" . $logo;
    if (isset($id)) {
        if ($_FILES['logo']['size'] === 0 || $_FILES['logo']['tmp_name'] === "none") {
            $update = $conn->query("UPDATE tenants SET tenant_name ='{$tenant_name}', store_number='{$store_number}', category='{$category}', contact='{$contact}', email='{$email}' WHERE id='$id'");

            $_SESSION['resp'] = "updated";

            echo '<script> window.location.href = "../" </script>';
        } else {


            $update = $conn->query("UPDATE tenants SET tenant_name ='{$tenant_name}', logo='{$logo}', store_number='{$store_number}' , category='{$category}', contact='{$contact}', email='{$email}' WHERE id='$id'");

            if ($update) {

                (move_uploaded_file($tempname, $folder));

                $_SESSION['resp'] = "updated";

                echo '<script> window.location.href = "../" </script>';
            }
        }
    } else {

        if ($_FILES["logo"]["size"] > 5000000) {

            $_SESSION['resp'] = "too_big";
            echo '<script> window.location.href = "../directory.php" </script>';
        } else {

            $insert = $conn->query("INSERT INTO tenants SET tenant_name ='{$tenant_name}', logo='{$logo}', store_number='{$store_number}', category='{$category}', contact='{$contact}', email='{$email}'");
        }

        if ($insert) {
            (move_uploaded_file($tempname, $folder));
            $_SESSION['resp'] = "added";
            echo '<script> window.location.href = "../directory.php" </script>';
        }
    }
    $conn->close();
}

//function add fees doc
function add_ad_doc()
{
    extract($_POST);
    global $conn;

    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);

    $document = $_FILES["document"]["name"];
    $tempname = $_FILES["document"]["tmp_name"];
    $folder = "../uploads/" . $document;

    if ($_FILES['document']['size'] === 0 || $_FILES['document']['tmp_name'] === "none") {


        echo '<script> window.location.href = "../admission" </script>';
    } else {


        $update = $conn->query("INSERT INTO admission SET document ='{$document}', tenant_name='$tenant_name'");

        if ($update) {

            (move_uploaded_file($tempname, $folder));

            $_SESSION['resp'] = "doc_updated";

            echo '<script> window.location.href = "../admission" </script>';
        }
    }

    $conn->close();
}
//function add fees doc
function add_p_doc()
{
    extract($_POST);
    global $conn;

    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);

    $document = $_FILES["document"]["name"];
    $tempname = $_FILES["document"]["tmp_name"];
    $folder = "../uploads/" . $document;

    if ($_FILES['document']['size'] === 0 || $_FILES['document']['tmp_name'] === "none") {


        echo '<script> window.location.href = "../admission" </script>';
    } else {


        $update = $conn->query("INSERT INTO policy SET document ='{$document}', tenant_name='$tenant_name'");

        if ($update) {

            (move_uploaded_file($tempname, $folder));

            $_SESSION['resp'] = "doc_updated";

            echo '<script> window.location.href = "../admission" </script>';
        }
    }

    $conn->close();
}
//function faculty Image
function f_image()
{
    extract($_POST);
    global $conn;

    $photo = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "../img/team/" . $photo;


    if ($_FILES['image']['size'] === 0 || $_FILES['image']['tmp_name'] === "none") {


        echo '<script> window.location.href = "../team" </script>';
    } else {


        $update = $conn->query("UPDATE faculty SET avatar='{$photo}' WHERE id='$faculty_id'");

        if ($update) {

            (move_uploaded_file($tempname, $folder));

            $_SESSION['resp'] = "image_updated";

            echo '<script> window.location.href = "../team" </script>';
        }
    }

    $conn->close();
}
//function activities
function update_carousel()
{
    extract($_POST);
    global $conn;

    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);
    $text = mysqli_real_escape_string($conn, $text);
    $photo = $_FILES["image"]["name"];
    $folder = "../img/banner/" . $photo;
    $tempname =  $_FILES["image"]["tmp_name"];

    if ($_FILES['image']['size'] === 0 || $_FILES['image']['tmp_name'] === "none") {
        $update = $conn->query("UPDATE corousel SET tenant_name ='{$tenant_name}', text='{$text}' WHERE id='$id'");

        $_SESSION['resp'] = "corousel_updated";

        echo '<script> window.location.href = "../" </script>';
    } else {

        if ($_FILES['image']['size'] < 300000) {

            $update = $conn->query("UPDATE corousel SET tenant_name ='{$tenant_name}', image='{$photo}', text='{$text}' WHERE id='$id'");

            if ($update) {

                (move_uploaded_file($tempname, $folder));

                $_SESSION['resp'] = "corousel_updated";

                echo '<script> window.location.href = "../" </script>';
            }
        } else {

            require 'compress.php';

            function convert_filesize($bytes, $decimals = 2)
            {
                $size = array('B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');
                $factor = floor((strlen($bytes) - 1) / 3);
                return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$size[$factor];
            }

            $photo = $_FILES["image"]["name"];
            $folder = "../img/banner/" . $photo;
            $file_extension = pathinfo($folder, PATHINFO_EXTENSION);

            $valid_ext = array('png', 'jpeg', 'jpg', 'JPG');

            if (in_array($file_extension, $valid_ext)) {

                $tempname =  $_FILES["image"]["tmp_name"];
                $imageSize = convert_filesize($_FILES["image"]["size"]);
                // Compress Image
                $compressed = compressImage($tempname, $folder, 30);
                // Compress failed

            } else {

                $_SESSION['resp'] = "too_big";
                echo '<script> window.location.href = "../" </script>';
            }
            if ($compressed) {
                $compressedImageSize = filesize($compressed);
                $compressedImageSize = convert_filesize($compressedImageSize);

                $status = 'success';
            }
            if ($status === 'success') {

                $update = $conn->query("UPDATE corousel SET tenant_name ='{$tenant_name}', image='{$photo}', text='{$text}' WHERE id='$id'");

                if ($update) {

                    (move_uploaded_file($tempname, $folder));

                    $_SESSION['resp'] = "corousel_updated";

                    echo '<script> window.location.href = "../" </script>';
                }
            } else {

                $_SESSION['resp'] = "too_big";
                echo '<script> window.location.href = "../" </script>';
            }
        }
    }
    $conn->close();
}

//function delete activities
function delete_story()
{
    extract($_GET);
    global $conn;

    $file = "../img/blog/" . $photo;
    $delete = $conn->query("DELETE FROM tenants WHERE id = '{$id}'");

    if ($delete) {
        unlink($file);
        $_SESSION['resp'] = "deleted";
        echo '<script> window.location.href = "../" </script>';
    }
    $conn->close();
}
//function delete activities
function delete_ad_doc()
{
    extract($_GET);
    global $conn;

    $file = "../uploads/" . $conn->query("SELECT document FROM admission WHERE id='$id'")->fetch_assoc()['document'];
    $delete = $conn->query("DELETE FROM admission WHERE id = '{$id}'");

    if ($delete) {
        unlink($file);
        $_SESSION['resp'] = "deleted";
        echo '<script> window.location.href = "../admission" </script>';
    }
    $conn->close();
}
function delete_p_doc()
{
    extract($_GET);
    global $conn;

    $file = "../uploads/" . $conn->query("SELECT document FROM policy WHERE id='$id'")->fetch_assoc()['document'];
    $delete = $conn->query("DELETE FROM policy WHERE id = '{$id}'");

    if ($delete) {
        unlink($file);
        $_SESSION['resp'] = "deleted";
        echo '<script> window.location.href = "../admission" </script>';
    }
    $conn->close();
}

//function update mission
function update_mission()
{
    extract($_POST);
    global $conn;

    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);
    $welcome = mysqli_real_escape_string($conn, $welcome);
    $desc_1 = mysqli_real_escape_string($conn, $desc_1);
    $desc_2 = mysqli_real_escape_string($conn, $desc_2);

    $photo = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "../img/" . $photo;


    if (empty($_FILES['image'])) {

        $update = $conn->query("UPDATE mission SET  welcome='{$welcome}', tenant_name ='{$tenant_name}', desc_1='{$desc_1}' , desc_2='{$desc_2}' WHERE id='$id'");

        $_SESSION['resp'] = "mission_updated";

        echo '<script> window.location.href = "../" </script>';
    } else {

        if ($_FILES["image"]["size"] > 500000) {

            $_SESSION['resp'] = "too_big";
            echo '<script> window.location.href = "../" </script>';
        } else {

            $update = $conn->query("UPDATE mission SET welcome='{$welcome}', tenant_name ='{$tenant_name}', image='{$photo}', desc_1='{$desc_1}', desc_2='{$desc_2}' WHERE id='$id'");

            if ($update) {

                move_uploaded_file($tempname, $folder);

                $_SESSION['resp'] = "mission_updated";

                echo '<script> window.location.href = "../" </script>';
            }
        }
    }


    $conn->close();
}

//function delete staff
function delete_staff()
{
    extract($_GET);
    global $conn;

    $file = "../uploads/" . $photo;

    $delete = $conn->query("DELETE FROM staff WHERE id = '{$id}'");

    if ($delete) {
        unlink($file);
        $_SESSION['resp'] = "deleted";
        echo '<script> window.location.href = "../about" </script>';
    }
    $conn->close();
}
//function logout session
function logout()
{
    extract($_GET);
    global $conn;
    unset($_SESSION['admin']);

    $_SESSION['resp'] = "loggedout";

    echo '<script> window.location.href = "../login" </script>';
}
//function gallery pics
function gallery()
{
    extract($_POST);
    global $conn;


    $photo = $_FILES["photo"]["name"];
    $tempname = $_FILES["photo"]["tmp_name"];
    $folder = "../uploads/" . $photo;

    if ($_FILES["photo"]["size"] > 500000) {

        $_SESSION['resp'] = "too_big";
        echo '<script> window.location.href = "../admin" </script>';
    } else {

        $insert = $conn->query("INSERT INTO gallery SET photo='{$photo}'");


        if ($insert) {
            (move_uploaded_file($tempname, $folder));
            $_SESSION['resp'] = "added";
            echo '<script> window.location.href = "../admin" </script>';
        }
    }
    $conn->close();
}
//function staff members
function add_staff()
{
    extract($_POST);
    global $conn;

    $position = mysqli_real_escape_string($conn, $position);
    $about = mysqli_real_escape_string($conn, $about);
    $full_name = mysqli_real_escape_string($conn, $full_name);


    $photo = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "../uploads/" . $photo;

    if ($_FILES["photo"]["size"] > 500000) {

        $_SESSION['resp'] = "too_big";
        echo '<script> window.location.href = "../about" </script>';
    } else {

        $insert = $conn->query("INSERT INTO staff SET photo='{$photo}', position='{$position}', about='{$about}', full_name='{$full_name}'");

        if ($insert) {
            (move_uploaded_file($tempname, $folder));
            $_SESSION['resp'] = "added";
            echo '<script> window.location.href = "../admin" </script>';
        }
    }
    $conn->close();
}
//function Admission
function admission()
{
    extract($_POST);
    global $conn;

    $firstname = mysqli_real_escape_string($conn, $firstname);
    $lastname = mysqli_real_escape_string($conn, $lastname);
    $email = mysqli_real_escape_string($conn, $email);
    $contact = mysqli_real_escape_string($conn, $contact);
    $gender = mysqli_real_escape_string($conn, $gender);
    $class_id = mysqli_real_escape_string($conn, $class_id);
    $about = mysqli_real_escape_string($conn, $about);
    $personal_id = mysqli_real_escape_string($conn, $personal_id);
    $student_id = mysqli_real_escape_string($conn, $student_id);

    $report = $_FILES["report"]["name"];
    $tempname = $_FILES["report"]["tmp_name"];
    $folder = "../uploads/" . $report;

    if ($_FILES["report"]["size"] > 500000) {

        $_SESSION['resp'] = "too_big";
        echo '<script> window.location.href = "../about" </script>';
    } else {

        $secret = "6Le03IAmAAAAABc-y6wSnvD6HSsmt-QBTqst_lXk";
        $response = $_POST['g-recaptcha-response'];
        $remoteip = $_SERVER['REMOTE_ADDR'];
        $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip";
        $data = file_get_contents($url);
        $row = json_decode($data, true);

        if ($row['success'] == "true") {

            $check = $conn->query("SELECT COUNT(id) AS exist FROM applicants WHERE contact='{$contact}' OR email='{$email}' OR personal_id='{$personal_id}' ")->fetch_assoc()['exist'];

            if ($check > 0) {

                $_SESSION['resp'] = "already_sent";
                echo '<script> window.location.href = "../admission" </script>';
            } else {

                $insert = $conn->query("INSERT INTO applicants SET report='{$report}', student_id='{$student_id}', personal_id ='{$personal_id}', firstname='{$firstname}', lastname='{$lastname}', email='{$email}', contact='{$contact}', gender='{$gender}', class_id='{$class_id}', about='{$about}'");

                if ($insert) {
                    (move_uploaded_file($tempname, $folder));
                    $_SESSION['resp'] = "added";
                    echo '<script> window.location.href = "../admission" </script>';
                }
            }
        } else {

            $_SESSION['resp'] = "robot";
            echo '<script> window.location.href = "../admission" </script>';
        }
        $conn->close();
    }
}
//function change organ
function update_intro()
{
    extract($_POST);
    global $conn;

    $tenant_name = mysqli_real_escape_string($conn, $tenant_name);
    $store_number = mysqli_real_escape_string($conn, $store_number);

    $insert = $conn->query("UPDATE intro SET tenant_name='{$tenant_name}', store_number='{$store_number}' WHERE id='{$id}'");

    if ($insert) {

        $_SESSION['resp'] = "updated";
        echo '<script> window.location.href = "../" </script>';
    }

    $conn->close();
}
//function update_faq
function update_faq()
{
    extract($_POST);
    global $conn;

    $question = mysqli_real_escape_string($conn, $question);
    $answer = mysqli_real_escape_string($conn, $answer);

    $insert = $conn->query("UPDATE faq SET question='{$question}', answer='{$answer}' WHERE id='{$id}'");

    if ($insert) {

        $_SESSION['resp'] = "updated";
        echo '<script> window.location.href = "../" </script>';
    }

    $conn->close();
}
