import re
from datetime import date, time

from pydantic import BaseModel, ConfigDict, Field, field_validator

EMAIL_RE = re.compile(r"^[^@\s]+@[^@\s]+\.[^@\s]+$")
CEDULA_RE = re.compile(r"^\d{6,15}$")
PHONE_RE = re.compile(r"^\d{7,10}$")
USERNAME_RE = re.compile(r"^[A-Za-z0-9_.-]{3,50}$")
APARTAMENTO_RE = re.compile(r"^\d{1,4}$")


def _clean_text(value: str) -> str:
    value = " ".join(value.split())
    if not value:
        raise ValueError("El campo no puede estar vacío")
    return value


def _validate_email(value: str) -> str:
    value = value.strip().lower()
    if not EMAIL_RE.fullmatch(value):
        raise ValueError("Correo electrónico inválido")
    return value


def _validate_password(value: str) -> str:
    if len(value) < 8:
        raise ValueError("La contraseña debe tener al menos 8 caracteres")
    if len(value.encode("utf-8")) > 72:
        raise ValueError("La contraseña no puede superar 72 bytes")
    if not re.search(r"[A-Za-z]", value) or not re.search(r"\d", value):
        raise ValueError("La contraseña debe incluir letras y números")
    return value


class Usuarios(BaseModel):
    id_usuario: int
    nombres: str
    apellidos: str
    cedula: str
    telefono: str | None = None
    email: str
    usuario: str
    rol: str

    model_config = ConfigDict(from_attributes=True)


class CreateUsuario(BaseModel):
    nombres: str = Field(min_length=1, max_length=50)
    apellidos: str = Field(min_length=1, max_length=50)
    cedula: str = Field(min_length=6, max_length=15)
    telefono: str = Field(min_length=7, max_length=10)
    usuario: str = Field(min_length=3, max_length=50)
    password: str = Field(min_length=8, max_length=72)
    email: str = Field(min_length=5, max_length=100)
    id_rol: int = Field(gt=0)
    apartamento: str | None = Field(default=None, max_length=4)

    @field_validator("nombres", "apellidos")
    @classmethod
    def clean_names(cls, value: str) -> str:
        return _clean_text(value)

    @field_validator("cedula")
    @classmethod
    def validate_cedula(cls, value: str) -> str:
        value = value.strip()
        if not CEDULA_RE.fullmatch(value):
            raise ValueError("La cédula debe tener entre 6 y 15 dígitos")
        return value

    @field_validator("telefono")
    @classmethod
    def validate_telefono(cls, value: str) -> str:
        value = value.strip()
        if not PHONE_RE.fullmatch(value):
            raise ValueError("El teléfono debe tener entre 7 y 10 dígitos")
        return value

    @field_validator("usuario")
    @classmethod
    def validate_usuario(cls, value: str) -> str:
        value = value.strip()
        if not USERNAME_RE.fullmatch(value):
            raise ValueError("El usuario solo admite letras, números, punto, guion y guion bajo")
        return value

    @field_validator("password")
    @classmethod
    def validate_password(cls, value: str) -> str:
        return _validate_password(value)

    @field_validator("email")
    @classmethod
    def validate_email(cls, value: str) -> str:
        return _validate_email(value)

    @field_validator("apartamento")
    @classmethod
    def validate_apartamento(cls, value: str | None) -> str | None:
        if value is None or value.strip() == "":
            return None
        value = value.strip()
        if not APARTAMENTO_RE.fullmatch(value):
            raise ValueError("El apartamento debe tener entre 1 y 4 dígitos")
        return value


class Ingresos(BaseModel):
    id_ingreso: int
    id_usuario: int
    residente: str
    fecha: date
    h_ingreso: time
    h_salida: time | None = None
    observaciones: str | None = None

    model_config = ConfigDict(from_attributes=True)


class CreateIngreso(BaseModel):
    fecha: date
    h_ingreso: time
    h_salida: time | None = None
    id_usuario: int = Field(gt=0)
    observaciones: str | None = Field(default=None, max_length=500)

    @field_validator("observaciones")
    @classmethod
    def clean_observaciones(cls, value: str | None) -> str | None:
        if value is None:
            return None
        value = value.strip()
        return value or None


class UpdateUser(BaseModel):
    nombres: str | None = Field(default=None, min_length=1, max_length=50)
    apellidos: str | None = Field(default=None, min_length=1, max_length=50)
    cedula: str | None = Field(default=None, min_length=6, max_length=15)
    telefono: str | None = Field(default=None, min_length=7, max_length=10)
    email: str | None = Field(default=None, min_length=5, max_length=100)
    id_rol: int | None = Field(default=None, gt=0)

    @field_validator("nombres", "apellidos")
    @classmethod
    def clean_names(cls, value: str | None) -> str | None:
        return _clean_text(value) if value is not None else None

    @field_validator("cedula")
    @classmethod
    def validate_cedula(cls, value: str | None) -> str | None:
        if value is None:
            return None
        value = value.strip()
        if not CEDULA_RE.fullmatch(value):
            raise ValueError("La cédula debe tener entre 6 y 15 dígitos")
        return value

    @field_validator("telefono")
    @classmethod
    def validate_telefono(cls, value: str | None) -> str | None:
        if value is None:
            return None
        value = value.strip()
        if not PHONE_RE.fullmatch(value):
            raise ValueError("El teléfono debe tener entre 7 y 10 dígitos")
        return value

    @field_validator("email")
    @classmethod
    def validate_email(cls, value: str | None) -> str | None:
        return _validate_email(value) if value is not None else None


class UpdateProfile(BaseModel):
    nombres: str | None = Field(default=None, min_length=1, max_length=50)
    apellidos: str | None = Field(default=None, min_length=1, max_length=50)
    telefono: str | None = Field(default=None, min_length=7, max_length=10)
    email: str | None = Field(default=None, min_length=5, max_length=100)

    @field_validator("nombres", "apellidos")
    @classmethod
    def clean_names(cls, value: str | None) -> str | None:
        return _clean_text(value) if value is not None else None

    @field_validator("telefono")
    @classmethod
    def validate_telefono(cls, value: str | None) -> str | None:
        if value is None:
            return None
        value = value.strip()
        if not PHONE_RE.fullmatch(value):
            raise ValueError("El teléfono debe tener entre 7 y 10 dígitos")
        return value

    @field_validator("email")
    @classmethod
    def validate_email(cls, value: str | None) -> str | None:
        return _validate_email(value) if value is not None else None


class ChangePassword(BaseModel):
    current_password: str = Field(min_length=1, max_length=72)
    new_password: str = Field(min_length=8, max_length=72)

    @field_validator("new_password")
    @classmethod
    def validate_password(cls, value: str) -> str:
        return _validate_password(value)


class LoginRequest(BaseModel):
    usuario: str = Field(min_length=1, max_length=50)
    password: str = Field(min_length=1, max_length=72)


class LoginResponse(BaseModel):
    id_usuario: int
    nombres: str
    apellidos: str
    cedula: str
    telefono: str | None = None
    email: str
    usuario: str
    id_rol: int
    rol: str


class Roles(BaseModel):
    id_rol: int
    rol: str

    model_config = ConfigDict(from_attributes=True)
