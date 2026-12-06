#!/usr/bin/env bash
set -e

# 1. Cargar variables de entorno y autenticar en ECR
set -a; source .env; set +a
aws ecr get-login-password --region $AWS_REGION | docker login --username AWS --password-stdin ${AWS_ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com

# 2. Crear secretos de Docker (si no existen)
for secret in db db_user db_password db_password_root db_host; do
  docker secret inspect $secret >/dev/null 2>&1 || echo "${!secret}" | docker secret create $secret -
done

# 3. Crear volúmenes requeridos por el stack
for volume in saferesidence_swarm basededatos grafana_data; do
  docker volume inspect $volume >/dev/null 2>&1 || docker volume create $volume
done

# 4. Desplegar los servicios en Docker Swarm
docker stack deploy --with-registry-auth -c stack.yaml aplicacion

# 5. Ejecutar las migraciones de Alembic
echo "Aplicando esquema de BD con Alembic..."

# Espera unos segundos a que el contenedor esté corriendo
sleep 8

# Obtener el ID del contenedor activo de la API
CONTAINER_ID=$(docker ps -q -f name=aplicacion_api-python | head -n 1)

# Ejecutar Alembic dentro del contenedor
docker exec $CONTAINER_ID sh -c "cd alembicApi && alembic revision --autogenerate -m 'Initial Configuration'"

sleep 5

docker exec $CONTAINER_ID sh -c "cd alembicApi && alembic upgrade head"

echo "¡Despliegue finalizado exitosamente!"