<?php
include_once "header.php"
print_r(value: $_SESSION)
?>
<main>

<div class="col-lg-5 mx-auto mt-5">
<div class="card">
<div  class="card-header">Add New Task</div>
<div class="card-body">
<form action="SaveTask.php" method="POST">
<input value="<?= $_SESSION['old_data']['title'] ?>" name="title" type="text" palceholder="Task title" class="form-control my-2">
   <span class="text-danger"><?= $_SESSION['form_errors']['title_error'] ?></span>
<input value="<?= $_SESSION['old_data']['description'] ?? null ?>" name="description" type="text" placeholder="Task description" class="form-control my-2">
     <span class="text-danger"><?= $_SESSION['form_errors']['description_error'] ?? null ?></span>
<input value="<?= $_SESSION['old_data']['deadline'] ?>" name="deadline" type="date" class="form-control my-2">
     <span class="text-danger"><?= $_SESSION['form_errors']['deadline_error'] ?></span>
<button class="btn btn-primary mt-2">Submit</button>
</form>
</div>
</div>
</div>
</main>
<?php
include "footer.php"
    session_unset()
    ?>