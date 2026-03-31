#!/usr/bin/env bash

# 1. Instalar el servidor NFS
sudo apt update && sudo apt install nfs-kernel-server -y

# 2. Crear la carpeta que compartiremos (nuestro "volumen raíz")
sudo mkdir -p /srv/nfs/share
sudo chown -R nobody:nogroup /srv/nfs/share
sudo chmod -R 777 /srv/nfs/share

# 3. Decirle a quién le damos permiso (sustituye por el rango de IP de tus 3 máquinas)

#echo "/srv/nfs/share 0.0.0.0/0(rw,sync,no_subtree_check,no_root_squash)" | sudo tee -a /etc/exports
# Re-exportamos con una opción extra de seguridad (insecure) 
# que ayuda cuando Docker intenta conectar desde puertos altos
echo "/srv/nfs/share 0.0.0.0/0(rw,sync,no_subtree_check,no_root_squash,fsid=0,insecure)" | sudo tee /etc/exports

sudo exportfs -rav
sudo systemctl restart nfs-kernel-server
# 4. Aplicar cambios
#sudo exportfs -a
#sudo systemctl restart nfs-kernel-server
