FROM python:3.12-slim
RUN useradd -m api_safe
WORKDIR /app

# Instalamos herramientas de red y edición
RUN apt-get update && apt-get install -y --no-install-recommends nano iputils-ping

# Instalamos las dependencias de Python en la imagen
# (Esto evita tener que instalarlas cada vez que arrancas el contenedor)
COPY requirements.txt .
RUN pip install --no-cache-dir --upgrade pip && \
pip install --no-cache-dir -r requirements.txt

COPY . .

RUN chown -R api_safe:api_safe /app

USER api_safe

EXPOSE 8000
CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "8000"]

