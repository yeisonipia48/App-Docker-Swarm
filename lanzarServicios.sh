#!/usr/bin/env bash



#echo "lanzando servicios docker swarm"

#export $(grep -v '^#' .env | xargs) && docker stack deploy -c stack.yaml aplicacion





echo "Lanzando servicios Docker Swarm..."

docker build -t saferesidence:v1 .
#set -a
#source apiSafe/.env 
#docker build -t api-python:v1 -f apiSafe/Dockerfile .
#set a+

#'set -a hace que todas las variables definidas a continuación se exporten automáticamente

set -a

source .env

set +a



docker stack deploy -c stack.yaml aplicacion



echo "Servicios lanzados. Verificando..."
