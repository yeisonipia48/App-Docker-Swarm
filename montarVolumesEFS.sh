#!/usr/bin/env bash
# Montas la raíz del EFS en tu servidor

sudo mount -t nfs4 -o nfsvers=4.1,rsize=1048576,wsize=1048576,hard,timeo=600,retrans=2,noresvport fs-046208d8c81179c19.efs.us-east-1.amazonaws.com:/ /mnt

# Creas todas las carpetas de un tirón
sudo mkdir -p /mnt/saferesidence_swarm /mnt/basededatos /mnt/api-files /mnt/grafana_data

# Ajustas permisos (Importante para que Docker pueda escribir)
sudo chmod -R 777 /mnt/
