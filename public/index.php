<?php
require_once '../app/config.php';
require_once $basepath . '/app/actions.php';

session_start();

// Handle form submissions (add / edit / delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add' && !empty($_POST['title'])) {
        createTask($pdo, $_POST['title']);
        $_SESSION["flash"] = "Task added successfully.";
    }

    if ($_POST['action'] === 'edit' && !empty($_POST['title']) && !empty($_POST['id'])) {
        updateTask($pdo, $_POST['id'], $_POST['title']);
        $_SESSION["flash"] = "Task updated successfully.";
    }

    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        deleteTask($pdo, $_POST['id']);
        $_SESSION["flash"] = "Task deleted successfully.";
    }

    header('Location: index.php');
    exit;
}

$tasks = getTasks($pdo);

include '../app/templates/header.php';

// Flash message display
if (isset($_SESSION["flash"])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'
        . htmlspecialchars($_SESSION["flash"]) .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    unset($_SESSION["flash"]);
}
?>

<div class="card shadow-sm">
  <div class="card-header bg-primary text-white">Add New Task</div>
  <div class="card-body">
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="input-group">
        <input type="text" name="title" class="form-control" placeholder="Enter task..." required>
        <button class="btn btn-success" type="submit">Add</button>
      </div>
    </form>
  </div>
</div>

<div class="mt-4">
  <h5>Your Tasks</h5>
  <ul class="list-group">
    <?php foreach ($tasks as $task): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <?= htmlspecialchars($task['title']) ?>
        <div>
          <button 
            class="btn btn-sm btn-outline-primary me-1" 
            data-bs-toggle="modal"
            data-bs-target="#editModal"
            data-id="<?= $task['id'] ?>"
            data-title="<?= htmlspecialchars($task['title']) ?>"
          >Edit</button>

          <button 
            class="btn btn-sm btn-outline-danger"
            data-bs-toggle="modal"
            data-bs-target="#deleteModal"
            data-id="<?= $task['id'] ?>"
            data-title="<?= htmlspecialchars($task['title']) ?>"
          >Delete</button>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit-id">
        <input type="hidden" name="action" value="edit">
        <div class="mb-3">
          <label for="edit-title" class="form-label">Task Title</label>
          <input type="text" class="form-control" id="edit-title" name="title" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Delete Task</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="delete-id">
        <input type="hidden" name="action" value="delete">
        <p>Are you sure you want to delete <strong id="delete-title"></strong>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
// populate edit modal
const editModal = document.getElementById('editModal')
editModal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget
  const id = button.getAttribute('data-id')
  const title = button.getAttribute('data-title')

  editModal.querySelector('#edit-id').value = id
  editModal.querySelector('#edit-title').value = title
})

// populate delete modal
const deleteModal = document.getElementById('deleteModal')
deleteModal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget
  const id = button.getAttribute('data-id')
  const title = button.getAttribute('data-title')

  deleteModal.querySelector('#delete-id').value = id
  deleteModal.querySelector('#delete-title').textContent = title
})
</script>

<?php include '../app/templates/footer.php'; ?>
