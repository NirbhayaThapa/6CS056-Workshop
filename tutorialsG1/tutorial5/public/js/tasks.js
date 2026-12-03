

console.log("tasks.js loaded");


const modal = document.getElementById("task-modal");
const modalBody = modal.querySelector(".modal-body");


// Open delete confirmation modal
async function openDeleteModal(button) {
    const id = button.dataset.id;


    try {
        const response = await fetch(`/tasks/${id}/delete`, {
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });


        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }


        const html = await response.text();


        modalBody.innerHTML = html;
        modal.style.display = "block";


    } catch (error) {
        console.error("Error loading delete modal:", error);
        alert("Could not load delete confirmation.");
    }
}


// Close modal
function closeModal() {
    modal.style.display = "none";
    modalBody.innerHTML = "";
}


// Close modal using close buttons
modal.addEventListener("click", function (event) {
    if (
        event.target.classList.contains("modal-close") ||
        event.target.classList.contains("cancel-delete")
    ) {
        closeModal();
    }


    // Close when clicking outside modal content
    if (event.target === modal) {
        closeModal();
    }
});


// Handle delete form submission
modal.addEventListener("submit", async function (event) {
    if (event.target.id !== "delete-task-form") return;


    event.preventDefault();


    const form = event.target;
    const id = form.dataset.id;
    const button = form.querySelector('button[type="submit"]');


    button.disabled = true;
    button.textContent = "Deleting...";


    try {
        const csrfToken = form.querySelector(
            'input[name="_token"]'
        ).value;


        const response = await fetch(`/tasks/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });


        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }


        // Remove task row from table
        const row = document.querySelector(
            tr[`data-task-id="${id}"`]
        );


        if (row) {
            row.remove();
        }


        closeModal();


    } catch (error) {
        console.error("Delete error:", error);
        alert("Failed to delete task.");


        button.disabled = false;
        button.textContent = "Confirm Delete";
    }
});