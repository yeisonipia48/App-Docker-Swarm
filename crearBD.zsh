#!/usr/bin/env zsh

unset contendor
contenedor=$(docker ps | grep -i mysql | awk '{print $1}')

if [[ -z $contenedor ]]; then
    echo "No se encontro el contenedor"
else
    echo "Entrando a la base de datos.."
    user=$(docker exec $contenedor cat /run/secrets/db_user)
    password=$(docker exec $contenedor cat /run/secrets/db_password)
    password_root=$(docker exec $contenedor cat /run/secrets/db_password_root)
    docker exec $contenedor mysql -u root -p$password_root -e "grant all privileges on SafeResidence.* to Yeison48@'%'"
    
    baseDatos=$(cat ./dockerSwarm/safe/base_datos.sql)
    docker exec $contenedor mysql -u $user -p$password -e "$baseDatos"
    resultado=$(docker exec $contenedor mysql -u $user -p$password -e "use SafeResidence; show tables;")
    echo $resultado
fi
