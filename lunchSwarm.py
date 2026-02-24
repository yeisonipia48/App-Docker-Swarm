import subprocess
import os
#con esta libreria cargamos las variables de entorno
from dotenv import load_dotenv

#cargamos las variables de entorno que estan en .env
load_dotenv()

#corremos el comando para desplegar los servicios
subprocess.run(["docker", "stack", "deploy", "-c", "stack.yaml", "aplicacion"])

conf = subprocess.run(["docker", "stack", "services", "aplicacion"])
print(conf)