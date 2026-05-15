from dbconexion import  Conexion
from pydantic import BaseModel
from typing import List
from fastapi import FastAPI
from dotenv import load_dotenv
import os
from sqlalchemy import text

load_dotenv()


app = FastAPI()
#conexion = Conexion(os.getenv('MYSQL_HOST'), os.getenv('MYSQL_USER'), os.getenv('MYSQL_PASSWORD'), os.getenv('MYSQL_DATABASE'))
with open('/run/secrets/db_password', 'r') as f:
    db_password = f.read().strip()
with open('/run/secrets/db_user', 'r') as f:
    db_user = f.read().strip()
with open('/run/secrets/db_host', 'r') as f:
    db_host = f.read().strip()
with open('/run/secrets/db', 'r') as f:
    db = f.read().strip()
conexion = Conexion(db_host, db_user, db_password, db)

class Usuarios(BaseModel):
    id_usuario: int
    nombres: str
    apellidos: str
    cedula: str
    telefono: str
    email: str
    usuario: str
    rol: str

@app.get('/users', response_model=List[Usuarios])

async def users():
    with conexion.conexion() as conn:
        query = text("""
        SELECT
        u.id_usuario,
        u.nombres,
        u.apellidos,
        u.cedula,
	u.telefono,
        u.email,
        u.usuario,
        r.rol
        FROM Usuarios u
        INNER JOIN roles r
        ON u.id_rol = r.id_rol
        """)
        result = conn.execute(query).all()
        return [r._mapping for r in result]
        
