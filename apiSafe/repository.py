from typing import Any, AsyncGenerator, List
from functools import lru_cache

from fastapi import Depends, HTTPException
from sqlalchemy import func, select, text
from sqlalchemy.exc import IntegrityError
from sqlalchemy.ext.asyncio import AsyncSession

from alembicApi import models
from dbconexion import Conexion
from schemas import CreateIngreso, CreateUsuario, UpdateProfile, UpdateUser
from Security.security import hash_password, verify_password


@lru_cache
def _get_con() -> Conexion:
    with open("/run/secrets/db_password", "r") as f:
        db_password = f.read().strip()
    with open("/run/secrets/db_user", "r") as f:
        db_user = f.read().strip()
    with open("/run/secrets/db_host", "r") as f:
        db_host = f.read().strip()
    with open("/run/secrets/db", "r") as f:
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

    async def ping(self) -> None:
        await self.session.execute(text("SELECT 1"))

    async def get_all(self) -> List[dict[str, Any]]:
        query = (
            select(
                models.Usuarios.id_usuario,
                models.Usuarios.nombres,
                models.Usuarios.apellidos,
                models.Usuarios.cedula,
                models.Usuarios.telefono,
                models.Usuarios.usuario,
                models.Usuarios.email,
                models.Roles.rol,
            )
            .join(models.Roles, models.Usuarios.id_rol == models.Roles.id_rol)
            .order_by(models.Usuarios.id_usuario)
        )

        result = await self.session.execute(query)
        return [dict(row) for row in result.mappings().all()]

    async def insert_ingreso(self, data: CreateIngreso) -> dict[str, Any]:
        ingreso = models.Ingresos(
            fecha=data.fecha,
            h_ingreso=data.h_ingreso,
            h_salida=data.h_salida,
            id_usuario=data.id_usuario,
            observaciones=data.observaciones,
        )

        try:
            self.session.add(ingreso)
            await self.session.commit()
            await self.session.refresh(ingreso)
        except IntegrityError:
            await self.session.rollback()
            raise HTTPException(
                status_code=400,
                detail="El usuario indicado no existe o el registro es inválido",
            )
        except Exception:
            await self.session.rollback()
            raise

        created = await self.get_ingreso(ingreso.id_ingreso)
        if not created:
            raise HTTPException(status_code=500, detail="No se pudo recuperar el registro creado")
        return created

    async def get_ingresos(self, id_usuario: int | None = None) -> List[dict[str, Any]]:
        query = (
            select(
                models.Ingresos.id_ingreso,
                models.Ingresos.id_usuario,
                func.concat(models.Usuarios.nombres, " ", models.Usuarios.apellidos).label("residente"),
                models.Ingresos.fecha,
                models.Ingresos.h_ingreso,
                models.Ingresos.h_salida,
                func.coalesce(models.Ingresos.observaciones, "").label("observaciones"),
            )
            .join(models.Usuarios, models.Usuarios.id_usuario == models.Ingresos.id_usuario)
            .order_by(models.Ingresos.fecha.desc(), models.Ingresos.h_ingreso.desc())
        )

        if id_usuario is not None:
            query = query.where(models.Ingresos.id_usuario == id_usuario)

        result = await self.session.execute(query)
        return [dict(row) for row in result.mappings().all()]

    async def get_ingreso(self, id_ingreso: int) -> dict[str, Any] | None:
        query = (
            select(
                models.Ingresos.id_ingreso,
                models.Ingresos.id_usuario,
                func.concat(models.Usuarios.nombres, " ", models.Usuarios.apellidos).label("residente"),
                models.Ingresos.fecha,
                models.Ingresos.h_ingreso,
                models.Ingresos.h_salida,
                func.coalesce(models.Ingresos.observaciones, "").label("observaciones"),
            )
            .join(models.Usuarios, models.Usuarios.id_usuario == models.Ingresos.id_usuario)
            .where(models.Ingresos.id_ingreso == id_ingreso)
        )

        result = await self.session.execute(query)
        row = result.mappings().first()
        return dict(row) if row else None

    async def get_user(self, id_usuario: int) -> dict[str, Any] | None:
        query = (
            select(
                models.Usuarios.id_usuario,
                models.Usuarios.nombres,
                models.Usuarios.apellidos,
                models.Usuarios.cedula,
                models.Usuarios.telefono,
                models.Usuarios.usuario,
                models.Usuarios.email,
                models.Roles.rol,
            )
            .join(models.Roles, models.Usuarios.id_rol == models.Roles.id_rol)
            .where(models.Usuarios.id_usuario == id_usuario)
        )

        result = await self.session.execute(query)
        row = result.mappings().first()
        return dict(row) if row else None

    async def get_user_by_id(self, id_usuario: int) -> models.Usuarios | None:
        return await self.session.get(models.Usuarios, id_usuario)

    async def authenticate_user(self, usuario: str, password: str) -> dict[str, Any] | None:
        query = select(models.Usuarios).where(models.Usuarios.usuario == usuario.strip())
        user = (await self.session.scalars(query)).first()
        if not user:
            return None

        try:
            if not verify_password(password, user.password):
                return None
        except Exception:
            return None

        role = await self.session.get(models.Roles, user.id_rol)
        return {
            "id_usuario": user.id_usuario,
            "nombres": user.nombres,
            "apellidos": user.apellidos,
            "cedula": user.cedula,
            "telefono": user.telefono,
            "email": user.email,
            "usuario": user.usuario,
            "id_rol": user.id_rol,
            "rol": role.rol if role else "",
        }

    async def update_user(self, id_usuario: int, data: UpdateUser) -> dict[str, Any] | None:
        user = await self.get_user_by_id(id_usuario)
        if not user:
            return None

        for key, value in data.model_dump(exclude_unset=True).items():
            setattr(user, key, value)

        try:
            await self.session.commit()
        except IntegrityError:
            await self.session.rollback()
            raise HTTPException(
                status_code=409,
                detail="La cédula, el usuario o el correo ya están registrados",
            )
        except Exception:
            await self.session.rollback()
            raise

        return await self.get_user(id_usuario)

    async def update_profile(self, id_usuario: int, data: UpdateProfile) -> dict[str, Any] | None:
        user = await self.get_user_by_id(id_usuario)
        if not user:
            return None

        for key, value in data.model_dump(exclude_unset=True).items():
            setattr(user, key, value)

        try:
            await self.session.commit()
        except IntegrityError:
            await self.session.rollback()
            raise HTTPException(status_code=409, detail="El correo ya está registrado")
        except Exception:
            await self.session.rollback()
            raise

        return await self.get_user(id_usuario)

    async def change_password(self, id_usuario: int, current_password: str, new_password: str) -> bool:
        user = await self.get_user_by_id(id_usuario)
        if not user:
            return False

        try:
            if not verify_password(current_password, user.password):
                return False
        except Exception:
            return False

        user.password = hash_password(new_password)
        try:
            await self.session.commit()
        except Exception:
            await self.session.rollback()
            raise
        return True

    async def create_user(self, data: CreateUsuario) -> dict[str, Any]:
        role_name = await self.session.scalar(
            select(models.Roles.rol).where(models.Roles.id_rol == data.id_rol)
        )
        if role_name is None:
            raise HTTPException(status_code=400, detail="El rol indicado no existe")

        if data.apartamento and role_name.strip().lower() != "propietario":
            raise HTTPException(
                status_code=400,
                detail="Solo los usuarios con rol Propietario pueden tener apartamento",
            )

        user = models.Usuarios(
            nombres=data.nombres,
            apellidos=data.apellidos,
            cedula=data.cedula,
            telefono=data.telefono,
            usuario=data.usuario,
            password=hash_password(data.password),
            email=data.email,
            id_rol=data.id_rol,
        )

        try:
            self.session.add(user)
            await self.session.flush()

            if data.apartamento:
                propietario = models.Propietarios(id_usuario=user.id_usuario)
                self.session.add(propietario)
                await self.session.flush()
                self.session.add(
                    models.Apartamentos(
                        numero=data.apartamento,
                        id_propietario=propietario.id_propietario,
                    )
                )

            await self.session.commit()
        except IntegrityError:
            await self.session.rollback()
            raise HTTPException(
                status_code=409,
                detail="La cédula, el usuario, el correo o el apartamento ya están registrados",
            )
        except Exception:
            await self.session.rollback()
            raise

        created = await self.get_user(user.id_usuario)
        if not created:
            raise HTTPException(status_code=500, detail="No se pudo recuperar el usuario creado")
        return created

    async def get_roles(self) -> List[models.Roles]:
        query = select(models.Roles).order_by(models.Roles.id_rol)
        result = await self.session.scalars(query)
        return list(result.all())
