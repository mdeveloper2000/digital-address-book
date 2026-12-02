const {  computed, createApp, onMounted, ref, watch } = Vue

const app = createApp({   

    setup() {

        const contacts = ref([])
        const contact = ref({ id: "", name: "", email: "", telephone: "", picture: null })
        const notes = ref([])
        const note_messages = ref({ type: "", message: "" })
        const contact_messages = ref({ type: "", message: "" })        
        const showNewNoteForm = ref(false)        
        const annotations = ref("")        
        const showContactsList = ref(true)
        const showNewContactForm = ref(false)
        const showContact = ref(false)
        const showEditContact = ref(false)
        const quantity = ref(10)        
        const searchInput = ref("")
        const note_length = computed(() => annotations.value.length)
        
        const list_notes = async () => {
            const formData = new FormData()
            formData.append("query", "list")
            fetch("./controllers/NoteController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"                    
                }
            })
            .then((res) => res.json())
            .then((data) => {
                notes.value = data
                if(notes.value.length === 0) {
                    displayMessage("note_messages", "warning", "There are no notes registered")
                }
                else if(notes.value.length === 1) {
                    displayMessage("note_messages", "info", `There is 1 note registered`)
                }
                else if(notes.value.length > 1 && notes.value.length < 30) {
                    displayMessage("note_messages", "info", `There are ${notes.value.length} notes registered`)
                }
                else if(notes.value.length === 30) {
                    displayMessage("note_messages", "danger", "You reached the limit of 30 notes")
                }
            })
        }

        const list_contacts = async () => {
            const formData = new FormData()
            formData.append("query", "list")
            formData.append("quantity", quantity.value)
            formData.append("searchInput", searchInput.value)
            fetch("./controllers/ContactController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                contacts.value = data                
                if(contacts.value.length === 0) {
                    displayMessage("contact_messages", "warning", "No contacts to display")
                }
                else if(contacts.value.length === 1) {
                    displayMessage("contact_messages", "info", "Displaying 1 contact")
                }
                else {
                    displayMessage("contact_messages", "info", `Displaying ${contacts.value.length} contacts`)
                }
            })
        }

        const saveNote = () => {
            const formData = new FormData()
            formData.append("query", "save")
            formData.append("annotations", annotations.value)
            fetch("./controllers/NoteController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                if(data) {
                    deactivateButtons()
                    annotations.value = ""
                    showNewNoteForm.value = false
                    displayMessage("note_messages", "success", "The note was created successfully. Redirecting...")
                    redirectTo()
                }
                else {
                    displayMessage("note_messages", "danger", "Error trying to create note")
                }
            })
        }

        const deleteNote = (id) => {
            const formData = new FormData()
            formData.append("query", "delete")
            formData.append("id", id)
            fetch("./controllers/NoteController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                if(data) {
                    notes.value = notes.value.filter(note => String(note.id) !== String(id))
                    displayMessage("note_messages", "success", "The note was deleted successfully")
                }
            })
        }

        const saveContact = () => {
            const formData = new FormData()
            formData.append("query", "save")
            formData.append("name", contact.value.name)
            formData.append("telephone", contact.value.telephone)
            formData.append("email", contact.value.email)
            if(contact.value.picture) {
                formData.append("picture", contact.value.picture)
            }
            fetch("./controllers/ContactController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                if(data) {
                    deactivateButtons()
                    displayMessage("contact_messages", "success", "Contact was created successfully. Redirecting...")
                    showNewContactForm.value = false
                    redirectTo()
                }
                else {
                    displayMessage("contact_messages", "danger", "Error trying to create contact")
                }
            })
        }
        
        const searchContacts = () => {
            if(searchInput.value !== "" && showContactsList.value) {
                list_contacts()
            }
        }
        
        const showContactModal = (contact) => {
            showContact.value = true
            const showModal = document.querySelector("#showModal")
            showModal.querySelector("img").src = `./pictures/${contact.picture}`
            showModal.querySelector("img").alt = contact.name
            showModal.querySelector(".modal-body .list-group-item-primary").textContent = `Name: ${contact.name}`
            showModal.querySelector(".modal-body .list-group-item-info").textContent = `Telephone: ${contact.telephone}`
            showModal.querySelector(".modal-body .list-group-item-success").textContent = `E-mail: ${contact.email}`            
        }

        const showEditContactForm = (editedContact) => {            
            showEditContact.value = true
            contact.value.id = editedContact.id
            contact.value.name = editedContact.name
            contact.value.telephone = editedContact.telephone
            contact.value.email = editedContact.email
            contact.value.picture = editedContact.picture
        }
        
        const updateContact = () => {
            const formData = new FormData()
            formData.append("query", "update")
            formData.append("id", contact.value.id)
            formData.append("name", contact.value.name)
            formData.append("telephone", contact.value.telephone)
            formData.append("email", contact.value.email)
            if(contact.value.picture) {
                formData.append("picture", contact.value.picture)
            }
            fetch("./controllers/ContactController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                if(data) {
                    deactivateButtons()
                    displayMessage("contact_messages", "success", "Contact was updated successfully. Redirecting...")
                    showEditContactForm.value = false
                    showEditContact.value = false
                    redirectTo()
                }
                else {
                    displayMessage("contact_messages", "danger", "Error trying to update contact")
                }
            })
        }

        const showDeleteModal = (id, picture) => {
            const deleteModal = document.querySelector("#deleteModal")
            deleteModal.querySelector("img").src = `./pictures/${picture}`
            const confirmButton = deleteModal.querySelector(".btn-danger")
            confirmButton.dataset.id = id
            confirmButton.dataset.picture = picture
        }
        
        const deleteContact = (id, picture) => {
            const formData = new FormData()
            formData.append("query", "delete")
            formData.append("id", id)
            formData.append("picture", picture)
            fetch("./controllers/ContactController.php", {
                body: formData,
                method: "POST",
                headers: {
                    "Accept": "application/json"
                }
            })
            .then((res) => res.json())
            .then((data) => {
                if(data) {
                    deactivateButtons()
                    contacts.value = contacts.value.filter(contact => String(contact.id) !== String(id))
                    displayMessage("contact_messages", "success", "Contact was deleted successfully. Redirecting...")
                    showNewContactForm.value = false
                    redirectTo()
                }
                else {
                    displayMessage("contact_messages", "danger", "Error trying to delete contact")
                }
            })
        }

        const deactivateButtons = () => {
            document.querySelectorAll("button.btn").forEach(button => {
                button.disabled = true
            })
        }

        const displayMessage = (div, type, message) => {
            if(div === "note_messages") {
                note_messages.value.type = type
                note_messages.value.message = message
            }
            else {
                contact_messages.value.type = type
                contact_messages.value.message = message
            }
        }

        const redirectTo = (page="index.html") => {
            setTimeout(() => {
                window.location.href = page
            }, 3000)
        }

        watch(showNewContactForm, (newValue) => {
            if(newValue) {
                contact.value.id = ""
                contact.value.name = ""
                contact.value.telephone = ""
                contact.value.email = ""
                contact.value.picture = null
            }
        })

        onMounted(() => {
            list_notes()
            list_contacts()
            document.addEventListener("DOMContentLoaded", () => {
                new bootstrap.Tooltip(document.body, {
                    selector: "[data-bs-title]",
                    trigger: "hover"
                })
            })
            document.addEventListener("show.bs.modal", () => {
                document.querySelectorAll("[data-bs-title]").forEach(el => {
                    bootstrap.Tooltip.getInstance(el)?.hide()
                })
            })
            document.addEventListener("click", (e) => {
                const trigger = e.target.closest("[data-bs-title]")
                if(trigger) {
                    bootstrap.Tooltip.getInstance(trigger)?.hide()
                }
            })
        })
        
        return {
            contacts, contact, notes, note_messages, contact_messages, showNewNoteForm, annotations,
            showContactsList, showNewContactForm, showContact, showEditContact, quantity, searchInput,
            note_length, saveNote, deleteNote, saveContact, searchContacts, showContactModal,
            showEditContactForm, updateContact, showDeleteModal, deleteContact
        }
    
    }

})

app.mount("#app")