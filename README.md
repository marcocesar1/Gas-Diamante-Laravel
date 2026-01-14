# 🚀 Proyecto Backend con Laravel

Este proyecto es una aplicación web que permite gestionar los gastos y ingresos de un proveedor.

URL de la aplicación en producción:

[https://oftalmologia-integral-texmelucan.art/gas-diamante-laravel/public/](https://oftalmologia-integral-texmelucan.art/gas-diamante-laravel/public/)

---

## 📋 Requisitos previos

Antes de comenzar, asegúrate de tener instalado lo siguiente:

- **Docker**
- **Docker Compose**

Puedes verificar la versión de Docker ejecutando el siguiente comando en tu terminal:

```bash
docker -v

# Debería mostrar algo como:
Docker version 20.10.23, build 100c701
```

Si no aparece la versión, puedes instalarla siguiendo las instrucciones de la documentación oficial de [Docker](https://docs.docker.com/engine/install/).


Una vez instalado docker, ingresa a la carpeta /docker y copia el archivo `.env.example` a `.env`.
para tener la configuración necesaria para las credenciales de la base de datos en el servicio de docker-compose.

En la raiz del proyecto tambien debes copiar el archivo `.env.example` a `.env` y cambiar las credenciales de la base de datos, si dejaste las mismas credenciales del archivo `/docker/.env` no necesitas cambiar nada.

Después de esto, ejecuta el siguiente comando para levantar los servicios de docker-compose:


```bash
cd docker
docker compose up
```

en otra terminal ejecuta el siguiente comando para ingresar al container de php:

```bash
docker exec -it gas_app bash
```

Si todo ha ido bien, deberías ver algo como esto:

```bash
root@gas_app:/var/www# 
```

Ahora puedes ejecutar los comandos de composer para instalar las dependencias del proyecto:

```bash
composer install
```

Correr las migraciones de la base de datos:

```bash
php artisan migrate
```

Una vez instaladas las dependencias, ejecuta el siguiente comando para ejecutar los seeders de la base de datos:

```bash
php artisan db:seed
```

Tambíen es necesario instalar los dependencias de node.js y npm:

```bash
npm install
```

Una vez instaladas las dependencias, puedes ejecutar el siguiente comando para levantar el servidor de desarrollo:

```bash
npm run dev
```

La aplicación por defecto estara corriendo en el puerto `8092` (puedes cambiar el puerto en el archivo docker-compose), para acceder a la aplicación en tu navegador con el siguiente enlace:

http://localhost:8092