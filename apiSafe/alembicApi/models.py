from datetime import date, time
from sqlalchemy import Date, ForeignKey, Integer, String, Text, Time
from sqlalchemy.orm import DeclarativeBase, Mapped, mapped_column, relationship


class Base(DeclarativeBase):
    pass


class Roles(Base):
    __tablename__ = "roles"

    id_rol: Mapped[int] = mapped_column(
        Integer, primary_key=True, autoincrement=True
    )
    rol: Mapped[str] = mapped_column(String(50), nullable=False, unique=True)

    usuarios = relationship("Usuarios", back_populates="rol")


class Usuarios(Base):
    __tablename__ = "Usuarios"

    id_usuario: Mapped[int] = mapped_column(
        Integer, primary_key=True, autoincrement=True
    )
    nombres: Mapped[str] = mapped_column(String(50), nullable=False)
    apellidos: Mapped[str] = mapped_column(String(50), nullable=False)
    cedula: Mapped[str] = mapped_column(String(15), nullable=False, unique=True)
    telefono: Mapped[str] = mapped_column(String(10), nullable=False)
    usuario: Mapped[str] = mapped_column(
        String(50), nullable=False, unique=True
    )
    password: Mapped[str] = mapped_column(String(255), nullable=False)
    email: Mapped[str] = mapped_column(
        String(100), nullable=False, unique=True
    )
    id_rol: Mapped[int] = mapped_column(
        Integer, ForeignKey("roles.id_rol"), nullable=False
    )

    rol = relationship("Roles", back_populates="usuarios", lazy="selectin")
    ingresos = relationship("Ingresos", back_populates="usuario")


class Ingresos(Base):
    __tablename__ = "ingresos"

    id_ingreso: Mapped[int] = mapped_column(
        Integer, primary_key=True, autoincrement=True
    )
    fecha: Mapped[date] = mapped_column(Date, nullable=False)
    h_ingreso: Mapped[time] = mapped_column(Time, nullable=False)

    # Corregido: Permite registrar ingresos sin hora de salida inicial
    h_salida: Mapped[time | None] = mapped_column(Time, nullable=True)

    id_usuario: Mapped[int] = mapped_column(
        Integer, 
        ForeignKey("Usuarios.id_usuario", ondelete='CASCADE',onupdate='CASCADE'), 
        nullable=False
    )

    # Corregido: El tipo de Python coincide con nullable=True
    observaciones: Mapped[str | None] = mapped_column(
        Text, nullable=True, server_default=""
    )

    usuario = relationship("Usuarios", back_populates="ingresos", lazy="selectin")

class Propietarios(Base):
    __tablename__ = 'propietarios'
    id_propietario: Mapped[int] = mapped_column(Integer, primary_key=True, autoincrement=True)
    id_usuario: Mapped[int] = mapped_column(
        Integer,
        ForeignKey("Usuarios.id_usuario", ondelete='CASCADE', onupdate='CASCADE'),
        nullable=False
        )

class Apartamentos(Base):
    __tablename__ = "apartamentos"
    id_dep: Mapped[int] = mapped_column(Integer, autoincrement=True, primary_key=True)
    numero: Mapped[str] = mapped_column(String(4), nullable=False)
    id_propietario: Mapped[int] = mapped_column(
        Integer, 
        ForeignKey("propietarios.id_propietario", ondelete='CASCADE', onupdate='CASCADE'),
        nullable=False
        )
