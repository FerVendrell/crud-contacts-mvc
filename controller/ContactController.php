<?php
// controller/ContactController.php
// El controlador recibe la acción, llama al modelo y carga la vista.

require_once __DIR__ . '/../model/Contact.php';

class ContactController
{
    // Muestra el listado
    public function index(): void
    {
        $contacts = Contact::all();
        require __DIR__ . '/../views/contacts/index.php';
    }

    // Muestra el formulario de creación
    public function create(array $old = [], array $errors = []): void
    {
        require __DIR__ . '/../views/contacts/create.php';
    }

    // Procesa el formulario de creación (POST)
    public function store(array $post): void
    {
        $errors = Contact::validate($post);

        // Si hay errores, volvemos al formulario mostrando errores
        if (!empty($errors)) {
            $this->create($post, $errors);
            return;
        }

        Contact::create($post);

        // Redirigir a la lista para evitar reenviar formulario al recargar
        header('Location: index.php?action=index');
        exit;
    }

    // Muestra el formulario de edición
    public function edit(int $id, array $old = [], array $errors = []): void
    {
        $contact = Contact::find($id);

        if (!$contact) {
            echo "Contacto no encontrado";
            return;
        }

        require __DIR__ . '/../views/contacts/edit.php';
    }

    // Procesa el formulario de edición (POST)
    public function update(int $id, array $post): void
    {
        $contact = Contact::find($id);

        if (!$contact) {
            echo "Contacto no encontrado";
            return;
        }

        $errors = Contact::validate($post);

        // Si hay errores, volvemos a editar
        if (!empty($errors)) {
            $this->edit($id, $post, $errors);
            return;
        }

        Contact::update($id, $post);

        header('Location: index.php?action=index');
        exit;
    }

    // Borrar (POST)
    public function destroy(int $id): void
    {
        $contact = Contact::find($id);

        if (!$contact) {
            echo "Contacto no encontrado";
            return;
        }

        Contact::delete($id);

        header('Location: index.php?action=index');
        exit;
    }
}