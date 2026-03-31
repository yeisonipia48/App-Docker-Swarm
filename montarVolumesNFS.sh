#!/usr/bin/env bash

# Definimos la ruta base
BASE_NFS="/srv/nfs/share"

# Creamos las subcarpetas que definiste en tu YAML
sudo mkdir -p $BASE_NFS/saferesidence_swarm
sudo mkdir -p $BASE_NFS/basededatos
sudo mkdir -p $BASE_NFS/api-files
sudo mkdir -p $BASE_NFS/grafana_data

# Damos permisos totales para que Docker no tenga problemas de escritura
sudo chmod -R 777 $BASE_NFS
sudo chown -R nobody:nogroup $BASE_NFS

echo "Carpetas creadas y permisos asignados en $BASE_NFS"
