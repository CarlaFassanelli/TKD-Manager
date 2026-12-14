# TKD Manager

Sistema web de gestión para academias de Taekwondo desarrollado con **Node.js**, **Express**, **EJS** y **MySQL**.

## Funcionalidades

- **Autenticación con roles** (`admin`, `profesor`, `alumno`) y opción de sesión persistente.
- **Dashboard** con indicadores de alumnos activos, grupos, cuotas pendientes, ingresos del mes y asistencia promedio.
- **Alumnos y Cinturones**: alta, edición, baja, graduaciones e historial cronológico de exámenes.
- **Grupos y Clases**: horarios, niveles e inscripción/desvinculación de alumnos.
- **Asistencias**: toma de lista diaria por grupo, porcentaje de presentismo e historial de clases.
- **Cuotas y Pagos**: generación masiva mensual, cobro, anulación y comprobante imprimible.
- **Planillas**: registro de entrega de planillas de examen y torneo.
- **Portal del Alumno**: vista exclusiva para que cada estudiante consulte sus clases, asistencias, graduaciones, cuotas, recibos y planillas.

## Estructura del Proyecto

```text
TKD Manager/
├── config/          # Conexión a MySQL (pool mysql2)
├── controllers/     # Lógica de negocio por módulo
├── database/        # Script SQL de esquema y datos iniciales (schema.sql)
├── middleware/      # Autenticación por roles y helpers de vistas
├── models/          # Acceso a datos por entidad
├── public/
│   ├── css/         # Hojas de estilo separadas por módulo
│   ├── img/         # Recursos gráficos
│   └── js/          # Scripts de cliente modularizados
├── routes/          # Definición y agregador de rutas Express
├── utils/           # Utilidades compartidas (fechas, formatos, sanitización)
├── views/
│   ├── layouts/     # Header, sidebar y footer del panel
│   ├── partials/    # Componentes EJS reutilizables (logo, alertas, auth)
│   └── ...          # Vistas por módulo
├── .env.example     # Plantilla de variables de entorno
├── server.js        # Punto de entrada de la aplicación
└── iniciar_servidor.bat
```

## Instalación y Uso

1. **Instalar dependencias:**
   ```bash
   npm install
   ```
2. **Configurar variables de entorno:**
   Copiar `.env.example` a `.env` y completar las credenciales de MySQL y `SESSION_SECRET`.
3. **Crear la base de datos:**
   Importar `database/schema.sql` en MySQL.
   - Usuario admin inicial: `admin@tkdmanager.com` / `admin123`
4. **Iniciar el servidor:**
   ```bash
   npm start
   ```
   O en modo desarrollo con recarga automática:
   ```bash
   npm run dev
   ```
   También se puede iniciar en Windows haciendo doble clic en `iniciar_servidor.bat`.
