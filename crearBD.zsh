#!/usr/bin/env zsh
ip=$(ip addr show enp44s0 | grep inet | awk '{print $2}' | cut -c 1-8)
echo "============================="
echo "Inicializando docker Swarm"
echo "=============================\n"
docker swarm leave --force

sleep 5s

docker swarm init --advertise-addr=$ip

sleep 4s
echo "============================="
echo "Creando Secretos"
echo "=============================\n"

set -a

source .env

set +a

echo $db | docker secret create db -
echo $db_user | docker secret create db_user -
echo $db_password | docker secret create db_password -
echo $db_password_root | docker secret create db_password_root -
echo $db_host | docker secret create db_host -

sleep 2s

echo "\n============================="
echo "creando volumenes..."
echo "=============================\n"

docker volume create basededatos
docker volume create grafana_data
docker volume create saferesidence_swarm

echo "\n============================="
echo "creando stack..."
echo "=============================\n"

docker stack deploy -c stack.yaml aplicacion
sleep 60s

contenedorSafe=$(docker ps | grep -m 1 saferesidence | awk '{print $1}')

echo "\n==================================================="
echo "copiando archivos a volumen saferesidence_swarm.."
echo "===================================================\n"

docker cp safe/. $contenedorSafe:/var/www/html


echo "\n====================="
echo "un momento..."
echo "======================\n"

sleep 15s

unset contenedor
contenedor=$(docker ps | grep -i mysql | awk '{print $1}')

if [[ -z $contenedor ]]; then
    echo "No se encontro el contenedor"
else
    echo "Entrando a la base de datos.."
    user=$(docker exec $contenedor cat /run/secrets/db_user)
    password=$(docker exec $contenedor cat /run/secrets/db_password)
    password_root=$(docker exec $contenedor cat /run/secrets/db_password_root)
    docker exec $contenedor mysql -u root -p$password_root -e "grant all privileges on SafeResidence.* to Yeison48@'%'"
    
    baseDatos=$(cat ./safe/base_datos.sql)
    docker exec $contenedor mysql -u $user -p$password -e "$baseDatos"
    resultado=$(docker exec $contenedor mysql -u $user -p$password -e "use SafeResidence; show tables;")
    echo $resultado
fi
