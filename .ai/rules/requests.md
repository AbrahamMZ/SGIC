---
paths:
  - 'app/Http/Requests/**'
---

# Requests

## Form Requests por modelo con mensajes en español
La validación de CRUD vive en Form Requests bajo `app/Http/Requests/<Modelo>/Store|Update<Modelo>Request.php`, con reglas en arreglos, `messages()` en español y `authorize()` en true (la autorización la hace el middleware role:).
