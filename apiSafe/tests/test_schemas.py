import pytest
from pydantic import ValidationError

from schemas import ChangePassword, CreateIngreso, CreateUsuario, UpdateProfile


def create_payload(**overrides):
    payload = {
        "nombres": "Ana Maria",
        "apellidos": "Perez",
        "cedula": "1020304050",
        "telefono": "3001234567",
        "usuario": "ana.perez",
        "password": "Clave123",
        "email": "ANA@EXAMPLE.COM",
        "id_rol": 3,
        "apartamento": "101",
    }
    payload.update(overrides)
    return payload


def test_create_usuario_valid_and_normalizes_email():
    user = CreateUsuario(**create_payload())
    assert user.email == "ana@example.com"
    assert user.apartamento == "101"
    assert user.nombres == "Ana Maria"


def test_create_usuario_accepts_empty_apartamento():
    user = CreateUsuario(**create_payload(apartamento="  "))
    assert user.apartamento is None


@pytest.mark.parametrize(
    "field,value",
    [
        ("email", "correo-invalido"),
        ("cedula", "12ab"),
        ("telefono", "123"),
        ("usuario", "us"),
        ("password", "sololetras"),
        ("apartamento", "12A"),
    ],
)
def test_create_usuario_rejects_invalid_fields(field, value):
    with pytest.raises(ValidationError):
        CreateUsuario(**create_payload(**{field: value}))


def test_create_ingreso_allows_missing_salida():
    ingreso = CreateIngreso(
        fecha="2026-12-05",
        h_ingreso="08:00",
        id_usuario=1,
    )
    assert ingreso.h_salida is None


def test_update_profile_rejects_invalid_phone():
    with pytest.raises(ValidationError):
        UpdateProfile(telefono="abc")


def test_change_password_requires_letter_and_number():
    with pytest.raises(ValidationError):
        ChangePassword(current_password="Actual123", new_password="sololetras")
