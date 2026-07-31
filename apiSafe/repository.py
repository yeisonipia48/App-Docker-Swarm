from dbconexion import Conexion
from alembicApi import models
from fastapi import Depends
from sqlalchemy import select, func
from schemas import CreateIngreso, UpdateUser, CreateUsuario
from typing import List, AsyncGenerator, Any
from sqlalchemy.ext.asyncio import AsyncSession
from functools import lru_cache
from Security.security import hash_password

@lru_cache
def _get_con() -> Conexion:
    with open('/run/secrets/db_password', 'r') as f:
        db_password = f.read().strip()
    with open('/run/secrets/db_user', 'r') as f:
        db_user = f.read().strip()
    with open('/run/secrets/db_host', 'r') as f:
        db_host = f.read().strip()
    with open('/run/secrets/db', 'r') as f:
        db = f.read().strip()
    return Conexion(db_host, db_user, db_password, db)

def get_con() -> Conexion:
    return _get_con()

async def get_conexion() -> AsyncGenerator[AsyncSession, None]:
    async with _get_con().get_session() as session:
        yield session

class Repository:
    def __init__(self, session: AsyncSession = Depends(get_conexion)) -> None:
        self.session = session

    async def get_all(self) -> List[dict[str,Any]]:
        query = select(
            models.Usuarios.id_usuario,
            models.Usuarios.nombres,
            models.Usuarios.apellidos,
            models.Usuarios.cedula,
            models.Usuarios.telefono,
            models.Usuarios.usuario,
            models.Usuarios.email,
            models.Roles.rol
            ).join(models.Roles, models.Usuarios.id_rol == models.Roles.id_rol)
        
        result = await self.session.execute(query)
        users = result.mappings().all()
        return [dict(r) for r in users]

    async def insert_ingreso(self, data: CreateIngreso) -> models.Ingresos:
        query = models.Ingresos(
            fecha = data.fecha,
            h_ingreso = data.h_ingreso,
            h_salida = data.h_salida,
            id_usuario = data.id_usuario,
            observaciones = data.observaciones
        )

        self.session.add(query)
        await self.session.commit()
        await self.session.refresh(query)

        return query

    async def get_ingresos(self) -> List[dict[str, Any]]:
        query = select(
            models.Ingresos.id_ingreso,
            func.concat(models.Usuarios.nombres, ' ', models.Usuarios.apellidos).label("residente"),
            models.Ingresos.fecha,
            models.Ingresos.h_ingreso,
            models.Ingresos.h_salida,
            func.coalesce(models.Ingresos.observaciones, '').label("observaciones")
        ).join(models.Usuarios, models.Usuarios.id_usuario == models.Ingresos.id_usuario)

        result = await self.session.execute(query)
        return [dict(r) for r in result.mappings().all()]

    async def get_user_by_id(self, id:int) -> models.Usuarios | None:
        user: models.Usuarios | None = await self.session.get(models.Usuarios, id)
        return user
    
    async def update_user(self, id: int, data: UpdateUser) -> models.Usuarios | None:
        user_update = await self.get_user_by_id(id)
        if not user_update:
            return None
        data_update = data.model_dump(exclude_unset=True)

        for key, value in data_update.items():
            setattr(user_update, key, value)

        await self.session.commit()
        await self.session.refresh(user_update)
        return user_update

    async def create_user(self, data: CreateUsuario) -> models.Usuarios:
        user = models.Usuarios(
            nombres = data.nombres,
            apellidos = data.apellidos,
            cedula = data.cedula,
            telefono = data.telefono,
            usuario = data.usuario,
            password= hash_password(data.password),
            email = data.email,
            id_rol = data.id_rol

        )

        self.session.add(user)
        await self.session.commit()
        await self.session.refresh(user)
        return user
    
    async def get_roles(self) -> List[models.Roles]:
        query = select(models.Roles)
        result = await self.session.scalars(query)
        roles = result.all()
        return list(roles)

