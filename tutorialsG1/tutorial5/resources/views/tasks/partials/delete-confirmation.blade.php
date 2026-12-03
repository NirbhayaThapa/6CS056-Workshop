<div>


    <h3>Delete Task</h3>


    <p>
        Are you sure you want to delete
        <strong>{{ $task->title }}</strong>?
    </p>


    <p>This action cannot be undone.</p>


    <form id="delete-task-form" data-id="{{ $task->id }}">


        @csrf


        @method('DELETE')


        <button type="submit" class="btn-danger">
            Confirm Delete
        </button>


        <button type="button" class="modal-close cancel-delete">
            Cancel
        </button>


    </form>


</div>