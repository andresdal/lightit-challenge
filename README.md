# Patient Registration API (Laravel)

API de registro de pacientes desarrollada con Laravel, PostgreSQL y Docker.

## Funcionalidades implementadas

- Endpoint `POST /api/patients/register`.
- Validación de datos con `FormRequest` de Laravel.
- Persistencia de pacientes en PostgreSQL.
- Carga de foto de documento (imagen) y almacenamiento en disco `public`.
- Envío de confirmación asíncrono mediante cola (`database`) para no bloquear la API.
- Arquitectura preparada para ampliar notificaciones a SMS usando adapter (`PatientNotificationSender`).
- Tests de funcionalidad y casos borde.

## Arquitectura y SOLID

- `PatientRegistrationService`: encapsula el caso de uso de registro (Single Responsibility).
- `PatientNotificationSender` (contrato): permite extender a nuevos canales (Open/Closed + Dependency Inversion).
- `EmailPatientNotificationSender`: implementación actual de envío por mail (adapter).
- `SendPatientRegistrationConfirmationJob`: desacopla la entrega de notificaciones de la request HTTP.

## Estructura principal

- `app/Http/Controllers/Api/PatientRegistrationController.php`
- `app/Http/Requests/RegisterPatientRequest.php`
- `app/Services/PatientRegistrationService.php`
- `app/Contracts/PatientNotificationSender.php`
- `app/Services/Notifications/EmailPatientNotificationSender.php`
- `app/Jobs/SendPatientRegistrationConfirmationJob.php`
- `app/Notifications/PatientRegisteredNotification.php`
- `database/migrations/2026_03_03_000003_create_patients_table.php`

## Requisitos

- Docker Desktop
- Docker Compose

## Levantar entorno

1. Crear archivo de entorno:

```bash
cp .env.example .env
```

2. Levantar contenedores:

```bash
docker compose up --build
```

Servicios:

- API Laravel: `http://localhost:8001`
- PostgreSQL: `localhost:5432`
- Mailpit UI: `http://localhost:8025`

## Endpoint

### Registrar paciente

`POST /api/patients/register`

`Content-Type: multipart/form-data`

Campos requeridos:

- `name` (string)
- `email` (email válido, único)
- `phone` (formato internacional, ej: `+5491122334455`)
- `document_photo` (imagen, máx 5MB)

Ejemplo con curl:

```bash
curl --request POST \
  --url http://localhost:8001/api/patients/register \
  --form "name=Jane Doe" \
  --form "email=jane.doe@example.com" \
  --form "phone=+5491122334455" \
  --form "document_photo=@/ruta/a/document.jpg"
```

## Cola y envío de email

- Se usa `QUEUE_CONNECTION=database`.
- El contenedor `queue` procesa `SendPatientRegistrationConfirmationJob`.
- El correo se inspecciona en Mailpit (`http://localhost:8025`).

## Ejecutar tests

Con contenedores levantados:

```bash
docker compose exec app php artisan test
```

## Nota para evolución a SMS

Para agregar SMS, crear una nueva implementación del contrato `PatientNotificationSender` (por ejemplo `SmsPatientNotificationSender`) y configurar una estrategia/composición de canales sin modificar el caso de uso de registro, cambiando simplemente el binding en AppServiceProvider (gracias a la Dependency Inversion)
```php
$this->app->bind(
    \App\Contracts\PatientNotificationSender::class,
    \App\Services\Notifications\SmsPatientNotificationSender::class // antes: EmailPatientNotificationSender
);
```
