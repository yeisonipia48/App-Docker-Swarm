#!/usr/bin/env zsh

# ==============================================================================
# FASE 1: CONSTRUCCIÓN DE ARTEFACTOS (IMÁGENES DE DOCKER)
# ==============================================================================
echo "\n======================="
echo "creando imagenes..."
echo "=======================\n"

sleep 2s

# Construcción de la imagen del frontend/aplicación principal
docker build -t saferesidence:v1 .

sleep 2s

# Construcción de la imagen para el microservicio de la API Python
docker build -t api-python:v1 ./apiSafe/.

sleep 3s

# ==============================================================================
# FASE 2: ORQUESTACIÓN DE CLÚSTER (DOCKER SWARM)
# ==============================================================================
# Extracción de la IP local desde la interfaz de red específica (enp44s0)
ip=$(ip addr show eno1 | grep -m 1 inet | awk '{print $2}' | cut -d/ -f1)

echo "============================="
echo "Inicializando docker Swarm"
echo "============================="
# Reset forzado del nodo para garantizar un estado limpio antes de la inicialización
docker swarm leave --force

sleep 5s

# Inicialización del clúster Swarm publicando el nodo en la IP capturada
docker swarm init --advertise-addr=$ip

sleep 4s

# ==============================================================================
# FASE 3: GESTIÓN DE SECRETOS Y VARIABLES DE ENTORNO
# ==============================================================================
echo "\n============================="
echo "Creando Secretos"
echo "=============================\n"

# Exportación automática de variables desde el archivo .env a la sesión actual
set -a
source .env
set +a

# Genera la API key interna si no existe en .env
if [[ -z "${api_key:-}" ]]; then
  api_key=$(openssl rand -hex 32)
  echo "api_key=$api_key" >> .env
fi

# Inyección de variables de entorno hacia Docker Secrets para persistencia segura
echo $db | docker secret create db -
echo $db_user | docker secret create db_user -
echo $db_password | docker secret create db_password -
echo $db_password_root | docker secret create db_password_root -
echo $db_host | docker secret create db_host -
echo $api_key | docker secret create api_key -

sleep 2s

# ==============================================================================
# FASE 4: INFRAESTRUCTURA DE ALMACENAMIENTO Y DESPLIEGUE
# ==============================================================================
echo "\n============================="
echo "creando volumenes..."
echo "=============================\n"

# Creación de volúmenes persistentes para base de datos, monitoreo y aplicación
docker volume create basededatos
docker volume create grafana_data
docker volume create saferesidence_swarm

echo "\n============================="
echo "creando stack..."
echo "=============================\n"

# Despliegue de los servicios definidos en el archivo manifest (stack.yaml)
docker stack deploy -c stack.yaml aplicacion

sleep 15s

# ==============================================================================
# FASE 5: POST-DESPLIEGUE (APROVISIONAMIENTO DE ARCHIVOS)
# ==============================================================================
# Captura dinámica del ID del contenedor en ejecución para el servicio SafeResidence


#echo "\n==================================================="
#echo "copiando archivos a volumen saferesidence_swarm.."
#echo "===================================================\n"

# Transferencia de archivos estáticos/configuración al contenedor en caliente

#intentosA=0
#vacio=true
#while [[ "$vacio" == "true" ]]; do
    ##((intentosA++))
    ##if [[ $intentosA -gt 5 ]]; then
	##echo "Demaciados intentos saliendo del ciclo..."
	##vacio=false
	##break
    ##fi
    ##contenedorSafe=$(docker ps | grep -m 1 saferesidence | awk '{print $1}')
    ##if [[ -z $contenedorSafe ]]; then
	##echo "Esperando para copiar..."
	##sleep 3
    ##else
	##docker cp safe/. $contenedorSafe:/var/www/html
	##vacio=false
    ##fi
#done

echo "\n====================="
echo "un momento..."
echo "======================\n"

sleep 10s

# ==============================================================================
# FASE 6: LÓGICA DE ESPERA ACTIVA (HEALTHCHECK) Y CONFIGURACIÓN DE BASE DE DATOS
# ==============================================================================
noesta=true
intentosB=0
while [[ "$noesta" == "true" ]]; do
    ((intentosB++))
    if [[ $intentosB -gt 7 ]]; then
        echo "Demaciados intentos saliendo del ciclo..."
        noesta=false
	break
    fi
    # Intento de localización del servicio MySQL dentro del stack
    contenedor=$(docker ps | grep -i mysql | awk '{print $1}')
    sleep 1
    
    if [[ -z $contenedor ]]; then
        echo "No se encontro el contenedor"
        sleep 2s
    else
        echo "Entrando a la base de datos.."
        sleep 2s

        # Recuperación de credenciales desde los puntos de montaje de Docker Secrets
        user=$(docker exec $contenedor cat /run/secrets/db_user)
        password=$(docker exec $contenedor cat /run/secrets/db_password)
        password_root=$(docker exec $contenedor cat /run/secrets/db_password_root)

        # Validación de disponibilidad del motor de base de datos (Healthcheck manual)
        docker exec $contenedor mysqladmin ping -u root -p$password_root --silent > /dev/null
    
        if [[ $? -ne 0 ]]; then
            echo "MySQL se está iniciando... (esperando 5s)"
            sleep 5
        else
            # Aplicación de privilegios administrativos al usuario de la aplicación
            docker exec $contenedor mysql -u root -p$password_root -e "GRANT ALL PRIVILEGES ON SafeResidence.* TO '$user'@'%';"
            
            # Carga del esquema de base de datos e importación de tablas
            crearDB=$(cat ./safe/base_datos.sql)
            docker exec $contenedor mysql -u $user -p$password -e $crearDB
            
            # Verificación final de la integridad de los datos importados
            resultado=$(docker exec $contenedor mysql -u $user -p$password -e "use SafeResidence; show tables;")
            echo $resultado
            
            # Ruptura del bucle al confirmar configuración exitosa
            noesta=false
        fi
    fi
done

echo "\n====================="
echo "Script Completado"
echo "=====================\n"
