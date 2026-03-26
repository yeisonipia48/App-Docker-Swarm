# !usr/bin/bash

echo "lanzando servicios docker swarm"
export $(grep -v '^#' .env | xargs) && docker stack deploy -c stack.yaml aplicacion
.
.
.
docker service ls
