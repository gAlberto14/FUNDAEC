# Despliegue de la revision de requerimientos

Las migraciones de `docker/migrations/` se cargan automaticamente solo cuando el
volumen de MySQL esta vacio (`docker-entrypoint-initdb.d`). En produccion, o en
cualquier entorno donde ya exista `db_data`, deben ejecutarse a mano.

## Procedimiento

1. Respaldar la base de datos:

   ```bash
   mysqldump -u root -p inventario_db > respaldo_pre_despliegue.sql
   ```

2. Revisar que migraciones ya estan aplicadas:

   ```sql
   SELECT version, applied_at FROM schema_migrations ORDER BY applied_at;
   ```

   Las migraciones de esta revision son, en orden:

   ```text
   docker/migrations/20261129_p1_02_modelos_atributos.sql
   docker/migrations/20261129_p1_03_login.sql
   docker/migrations/20261203_inventario_formularios_categorias.sql
   docker/migrations/20261206_p1_04_roles_traslados.sql
   docker/migrations/20261207_p2_04_traslados_zona_roles.sql
   docker/migrations/20261213_p1_04_unicidad_usuarios.sql
   docker/migrations/20261218_p6_notificacion_revisada.sql
   docker/migrations/20261219_p7_sst_inventario.sql
   docker/migrations/20261220_garantia_activos.sql
   docker/migrations/20261220_novedades_inventario.sql
   docker/migrations/20261220_perifericos_registro.sql
   docker/migrations/20261220_roles_permisos_granulares.sql
   docker/migrations/20261223_sedes_areas_sin_zona_piso.sql
   ```

   Ejecutar solo las pendientes, en ese orden. Ejemplo con un cliente MySQL:

   ```bash
   mysql -u root -p inventario_db < docker/migrations/20261206_p1_04_roles_traslados.sql
   mysql -u root -p inventario_db < docker/migrations/20261207_p2_04_traslados_zona_roles.sql
   mysql -u root -p inventario_db < docker/migrations/20261213_p1_04_unicidad_usuarios.sql
   mysql -u root -p inventario_db < docker/migrations/20261218_p6_notificacion_revisada.sql
   mysql -u root -p inventario_db < docker/migrations/20261219_p7_sst_inventario.sql
   mysql -u root -p inventario_db < docker/migrations/20261220_garantia_activos.sql
   mysql -u root -p inventario_db < docker/migrations/20261220_novedades_inventario.sql
   mysql -u root -p inventario_db < docker/migrations/20261220_perifericos_registro.sql
   mysql -u root -p inventario_db < docker/migrations/20261220_roles_permisos_granulares.sql
   mysql -u root -p inventario_db < docker/migrations/20261223_sedes_areas_sin_zona_piso.sql
   ```

   En TiDB Cloud usar el host, puerto `4000`, usuario y certificado TLS del
   cluster. Las migraciones son compatibles con TiDB Cloud: no usan
   procedimientos almacenados ni `DELIMITER`. Es preferible ejecutarlas con el
   cliente `mysql` que desde el SQL Editor, porque usan variables de sesion.

   La migracion `20261206_p1_04_roles_traslados.sql` conserva internamente el
   marcador de version `20261206_p1_04_p2_04`; no cambiarlo para no reaplicar
   sobre bases donde ya se ejecuto.

   La migracion `20261213_p1_04_unicidad_usuarios.sql` agrega los indices
   unicos de correo, nombre de usuario y una credencial por usuario. Si
   encuentra datos duplicados, el `INSERT` falla y el nombre de la tabla
   `p104_error_*` indica el tipo de duplicado. Para diagnosticar:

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

## Activos antiguos sin area / dependencia (N-14)

Los activos creados antes de que el area / dependencia fuera obligatoria pueden
tener ese campo en `NULL`, y la pantalla de edicion no permite cambiar la
ubicacion. La opcion recomendada es registrarlos mediante un traslado (con su
motivo), de modo que el historial quede completo. Si se prefiere una migracion
de datos, acordar previamente con FUNDAEC el area / dependencia por defecto; no
asignarla de forma automatica sin validacion. Las columnas historicas de piso y
zona se conservan en la base de datos, pero ya no se usan en la aplicacion.
