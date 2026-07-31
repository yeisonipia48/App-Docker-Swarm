from pydantic import BaseModel, ConfigDict
from datetime import date, time

class Usuarios(BaseModel):
    id_usuario: int
    nombres: str
    apellidos: str
    cedula: str
    telefono: str
    email: str
    usuario: str
    rol: str

    model_config=ConfigDict(from_attributes=True)

class CreateUsuario(BaseModel):
    nombres: str
    apellidos: str
    cedula: str
    telefono: str
    usuario: str
    password:str
    email: str
    id_rol:int

class Ingresos(BaseModel):
    id_ingreso: int
    residente: str
    fecha: date
    h_ingreso: time
    h_salida: time
    observaciones: str | None = None

    model_config = ConfigDict(from_attributes=True)

class CreateIngreso(BaseModel):
    fecha: date
    h_ingreso: time
    h_salida: time
    id_usuario: int
    observaciones: str | None = None

class UpdateUser(BaseModel):
    nombres: str | None = None    
    apellidos: str | None = None  
    cedula: str | None = None 
    telefono: str | None = None   
    email: str | None = None  
    id_rol: int | None = None 

class Roles(BaseModel):
    id_rol: int
    rol: str

    model_config=ConfigDict(from_attributes=True)
