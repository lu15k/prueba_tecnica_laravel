**Prueba Técnica Laravel - Garantías Comunitarias**  

A continuación, se describen las tareas que debes realizar en el framework Laravel para completar esta prueba técnica:  

---

### **Guía de Inicio**

Este proyecto ya ha sido configurado con las correcciones necesarias.

**1. Requisitos previos:**
- PHP >= 8.1
- Composer
- MySQL

**2. Ejecución:**
Para iniciar el servidor de desarrollo, ejecuta:
```bash
php artisan serve
```
El servidor estará disponible en: [http://127.0.0.1:8000](http://127.0.0.1:8000)

**Nota:** Si tienes problemas con `php artisan serve`, puedes usar el servidor integrado de PHP directamente:
```bash
php -S localhost:8000 -t public
```

**3. Verificación:**
Para ejecutar las pruebas automatizadas y verificar el funcionamiento:
```bash
php artisan test
```

Para verificar específicamente el CRUD de Entidades:
```bash
php artisan test tests/Feature/EntidadCrudTest.php
```

---

### **Tareas a realizar**  

1. **Configuración inicial:**  
   - Instala Laravel localmente en tu entorno de desarrollo.  
   - Configura las variables de entorno en el archivo `.env` para establecer la conexión a la base de datos.  

2. **Solución de errores:**  
   - Identifica y corrige los posibles errores que impidan la correcta ejecución del backend.  

3. **CRUD de Entidades:**  
   - Verifica que el CRUD de Entidades funcione correctamente.  
   - Realiza las correcciones necesarias para garantizar su funcionalidad.  

4. **Relaciones de modelos:**  
   - Define las relaciones entre los modelos `Contactos` y `Entidades`, asegurando que estén correctamente configuradas en los modelos respectivos.  

5. **CRUD de Contactos:**  
   - Crea un controlador para `Contactos` con las siguientes validaciones:  
     - **Entidad existente:** Verifica que la entidad asociada exista en la tabla `entidades` antes de crear o actualizar un contacto.  
     - **Evitar duplicados:** Asegúrate de que no se repitan el nombre y el email del contacto en la base de datos.  
   - Implementa todas las operaciones básicas del CRUD (crear, leer, actualizar y eliminar).  

6. **Migración de Contactos:**  
   - Crea una migración para agregar un campo `identificacion` obligatorio en la tabla `contactos`.  
   - Asegúrate de que el campo `identificacion` sea único y obligatorio para la creación y edición de contactos.  

---

---

### **Documentación de la API**

A continuación se listan los endpoints disponibles en la API:

**URL Base:** `http://localhost:8000/api`
**Entidades**
- `GET /api/entidades` - Listar todas las entidades.
- `POST /api/entidades` - Crear una nueva entidad.
- `GET /api/entidades/{id}` - Obtener una entidad específica.
- `PUT /api/entidades/{id}` - Actualizar una entidad.
- `DELETE /api/entidades/{id}` - Eliminar una entidad.

**Contactos**
- `GET /api/contactos` - Listar todos los contactos.
- `POST /api/contactos` - Crear un nuevo contacto.
- `GET /api/contactos/{id}` - Obtener un contacto específico.
- `PUT /api/contactos/{id}` - Actualizar un contacto.
- `DELETE /api/contactos/{id}` - Eliminar un contacto.

---

### **Instrucciones de entrega**  
1. **Rama para cambios:**  
   - En Git Hub Haz clic en el botón Fork (ubicado en la esquina superior derecha del repositorio)
   - Clonar el Fork en tu máquina local
   - Crea una rama en el repositorio siguiendo el formato: **[Tus iniciales]_[Número de identificación]**.
   - Realiza todos los cambios necesarios en esta rama.

2. **Pull Request:**  
   - Una vez completadas las tareas, sube tus cambios al repositorio.  
   - Crea un **Pull Request** desde la rama de tu fork hacia la rama principal del repositorio original. 

3. **Entrega alternativa:**  
   - Si encuentras dificultades para realizar el Pull Request, sigue estos pasos:  
     - Comprime la carpeta del proyecto Laravel.  
     - Excluye la carpeta `vendor` para reducir el tamaño del archivo.  
     - Sube el archivo comprimido a una plataforma de almacenamiento en la nube (OneDrive, Google Drive, etc.).  
     - Comparte el enlace de descarga en un correo dirigido a la persona que te envió esta prueba.  

4. **Formato de entrega por correo:**  
   - Incluye en el correo una descripción breve del trabajo realizado y cualquier detalle relevante sobre la prueba.  
   - Si usaste almacenamiento en la nube, proporciona el enlace de descarga al archivo comprimido.  

---

Si tienes preguntas o necesitas asistencia técnica durante la ejecución de esta prueba, comunícate con el contacto que te proporcionó esta tarea. ¡Éxito en la prueba! 😊
