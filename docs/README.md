# Bookly – API CSR (PHP) MVC + CSV

Bookly es un servicio web de reservas de citas para profesionales (peluquerías, fisioterapeutas, academias, etc.).
La API permite gestionar **clientes**, **servicios** y **reservas**.

## Base URL (Apache)
`http://localhost/dwes03/public`

> Si tu carpeta no se llama `dwes03`, cambia el base path en: `app/Http/Request.php` (`$base = '/dwes03/public';`).

## Endpoints CRUD
Base: `/api/v1`

### Clients
- GET    `/clients`
- GET    `/clients/{id}`
- POST   `/clients`
- PUT    `/clients/{id}`
- DELETE `/clients/{id}`

### Services
- GET    `/services`
- GET    `/services/{id}`
- POST   `/services`
- PUT    `/services/{id}`
- DELETE `/services/{id}`

### Reservations
- GET    `/reservations`
- GET    `/reservations/{id}`
- POST   `/reservations`
- PUT    `/reservations/{id}`
- DELETE `/reservations/{id}`
