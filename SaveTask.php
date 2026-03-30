<?php


$title = $_REQUEST['title']
$description = $_REQUEST['description']
$deadline = $_REQUEST['deadline']
$errors = []
$todayDate = strtotime(datetime: date(format: 'y-m-d'))
$deadlineDate = strtotime(datetime: $deadline)
    echo $todayDate . "<br>"
    echo $deadlineDate
    exit()

    if (empty($title)){
    $errors['title_error'] = "title koi??"
        } else if(strlen(string: $title) < 3 || strlen(string: $title) > 60 ){
    $errors['title_error'] = "title should be greater than 3 and less than 60 char!"
        }



if(strlen(string: $description) > 200){
    $errors['description_error'] = "Description under 200 char!"
        }


if($deadlineDate < $todayDate){
    $errors['deadline_error'] = "Date must be today or a future date!"
        }


//print_r(value: count(value: $errors))


    if(count(value: $errors) > 0){
    $_SESSION['form_error'] = $errors
         $_SESSION['old_data'] = $_REQUEST
    header(header: "Location:../index.php")
        }