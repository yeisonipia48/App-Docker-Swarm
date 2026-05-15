FROM python:3.12-slim

WORKDIR /app

# Instalamos herramientas de red y edición
RUN apt-get update && apt-get install -y nano iputils-ping

# Instalamos las dependencias de Python en la imagen
# (Esto evita tener que instalarlas cada vez que arrancas el contenedor)
COPY requirements.txt .
RUN pip install --upgrade pip
RUN pip install -r requirements.txt

COPY . .
EXPOSE 8000
CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "8000"]

