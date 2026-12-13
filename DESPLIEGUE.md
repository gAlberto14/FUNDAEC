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
   mysql -u root -p inventario_db < docker/migrations/20261213_p1_04_unicidad_usuarios.sql
   ```

   La migracion `20261206_p1_04_roles_traslados.sql` conserva internamente el
   marcador de version `20261206_p1_04_p2_04`; no cambiarlo para no reaplicar
   sobre bases donde ya se ejecuto.

   La migracion `20261213_p1_04_unicidad_usuarios.sql` agrega los indices
   unicos de correo, nombre de usuario y una credencial por usuario. Si
   encuentra datos duplicados, se detiene con un mensaje claro; depure esos
   registros y vuelva a ejecutarla. Para diagnosticar:

   ```sql
   SELECT correo, COUNT(*) FROM usuarios GROUP BY correo HAVING COUNT(*) > 1;
   SELECT nombre_usuario, COUNT(*) FROM credenciales_ingreso
   GROUP BY nombre_usuario HAVING COUNT(*) > 1;
   SELECT usuario_cedula, COUNT(*) FROM credenciales_ingreso
   GROUP BY usuario_cedula HAVING COUNT(*) > 1;
   ```

3. Desplegar el codigo nuevo.

4. Las sesiones abiertas ya no necesitan cerrarse: en cada peticion se
   revalida el rol y el estado de la cuenta. Un cambio de rol o una
   desactivacion se aplican de inmediato.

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
