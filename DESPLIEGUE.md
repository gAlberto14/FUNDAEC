# Despliegue de la revision de requerimientos

Las migraciones de `docker/migrations/` se cargan automaticamente solo cuando el
volumen de MySQL esta vacio (`docker-entrypoint-initdb.d`). En produccion, o en
cualquier entorno donde ya exista `db_data`, deben ejecutarse a mano.

## Procedimiento

1. Respaldar la base de datos:

   ```bash
   mysqldump -u root -p inventario_db > respaldo_pre_despliegue.sql
   ```

2. Ejecutar las migraciones en este orden:

   ```bash
   mysql -u root -p inventario_db < docker/migrations/20261206_p1_04_roles_traslados.sql
   mysql -u root -p inventario_db < docker/migrations/20261207_p2_04_traslados_zona_roles.sql
   ```

   La migracion `20261206_p1_04_roles_traslados.sql` conserva internamente el
   marcador de version `20261206_p1_04_p2_04`; no cambiarlo para no reaplicar
   sobre bases donde ya se ejecuto.

3. Desplegar el codigo nuevo.

4. Cerrar las sesiones abiertas. El rol guardado en sesion puede conservar el
   nombre anterior (`OPERADOR LOGISTICO`) hasta que el usuario vuelva a entrar.

5. Configurar el cron externo:

   - Definir `CRON_TOKEN` con un valor largo y aleatorio, fuera del repositorio
     (por ejemplo `openssl rand -hex 32`).
   - Llamar a `/cron/vencimientos` con la cabecera `X-Cron-Token`. Evitar
     `?token=` en la URL porque queda registrado en los logs.

## Activos antiguos sin piso ni area (N-14)

Los activos creados antes de que piso y area fueran obligatorios pueden tener
esos campos en `NULL`, y la pantalla de edicion no permite cambiar la ubicacion.
La opcion recomendada es registrarlos mediante un traslado (con su motivo), de
modo que el historial quede completo. Si se prefiere una migracion de datos,
acordar previamente con FUNDAEC el piso y el area por defecto; no asignarlos de
forma automatica sin validacion.
