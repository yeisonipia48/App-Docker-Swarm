import logging
import os
import secrets
from contextlib import asynccontextmanager
from pathlib import Path
from typing import Any, AsyncGenerator, List

from fastapi import Depends, FastAPI, HTTPException, Request, status
from fastapi.responses import JSONResponse
from slowapi import Limiter, _rate_limit_exceeded_handler
from slowapi.errors import RateLimitExceeded
from slowapi.util import get_remote_address
from sqlalchemy import text

from alembicApi import models
from repository import Repository, get_con
from schemas import (
    ChangePassword,
    CreateIngreso,
    CreateUsuario,
    Ingresos,
    LoginRequest,
    LoginResponse,
    Roles,
    UpdateProfile,
    UpdateUser,
    Usuarios,
)


def _read_api_key() -> str:
    secret_path = Path("/run/secrets/api_key")
    if secret_path.is_file():
        return secret_path.read_text(encoding="utf-8").strip()
    return os.getenv("API_KEY", "").strip()


API_KEY = _read_api_key()
PUBLIC_PATHS = {"/health", "/docs", "/openapi.json", "/redoc"}


@asynccontextmanager
async def lifespan(app: FastAPI) -> AsyncGenerator[None, None]:
    try:
        async with get_con().get_session() as conn:
            await conn.execute(text("SELECT 1"))
        logging.getLogger("app").info("Conexión a la base de datos establecida")
    except Exception as exc:
        logging.getLogger("app").error("Error crítico conectando a la base de datos: %s", exc)
        raise

    yield
    await get_con().engine.dispose()


limiter = Limiter(key_func=get_remote_address)

app = FastAPI(
    title="Safe Residence API",
    version="1.0.0",
    description="API interna de usuarios y control de accesos de Safe Residence.",
    lifespan=lifespan,
)
app.state.limiter = limiter
app.add_exception_handler(RateLimitExceeded, _rate_limit_exceeded_handler)

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("app")


@app.middleware("http")
async def require_api_key(request: Request, call_next):
    if request.url.path in PUBLIC_PATHS:
        return await call_next(request)

    if not API_KEY:
        logger.error("API_KEY no configurada: se rechazan las peticiones")
        return JSONResponse(status_code=500, content={"detail": "API key no configurada"})

    provided = request.headers.get("x-api-key", "")
    if not secrets.compare_digest(provided, API_KEY):
        return JSONResponse(status_code=401, content={"detail": "No autorizado"})

    return await call_next(request)


@app.middleware("http")
async def security_headers(request: Request, call_next):
    response = await call_next(request)
    response.headers["X-Content-Type-Options"] = "nosniff"
    response.headers["Referrer-Policy"] = "no-referrer"
    if request.url.path not in PUBLIC_PATHS:
        response.headers["Cache-Control"] = "no-store"
    return response


@app.get("/health")
async def health() -> dict[str, str]:
    try:
        async with get_con().get_session() as session:
            await session.execute(text("SELECT 1"))
    except Exception:
        raise HTTPException(status_code=503, detail="Base de datos no disponible")
    return {"status": "ok"}


@app.post("/auth/login", response_model=LoginResponse)
@limiter.limit("30/minute")
async def login(
    request: Request,
    data: LoginRequest,
    repo: Repository = Depends(),
) -> dict[str, Any]:
    user = await repo.authenticate_user(data.usuario, data.password)
    if not user:
        raise HTTPException(status_code=401, detail="Usuario o contraseña incorrectos")
    return user


@app.get("/users", response_model=List[Usuarios])
@limiter.limit("120/minute")
async def users(request: Request, repo: Repository = Depends()) -> List[dict[str, Any]]:
    return await repo.get_all()


@app.get("/ingresos", response_model=List[Ingresos])
async def get_ingresos(
    id_usuario: int | None = None,
    repo: Repository = Depends(),
) -> List[dict[str, Any]]:
    return await repo.get_ingresos(id_usuario)


@app.get("/users/{id}", response_model=Usuarios)
async def get_user(id: int, repo: Repository = Depends()) -> dict[str, Any]:
    user = await repo.get_user(id)
    if not user:
        raise HTTPException(status_code=404, detail="Usuario no encontrado")
    return user


@app.get("/roles", response_model=List[Roles])
async def roles(repo: Repository = Depends()) -> List[models.Roles]:
    return await repo.get_roles()


@app.post("/ingresos", status_code=status.HTTP_201_CREATED, response_model=Ingresos)
async def ingresos(data: CreateIngreso, repo: Repository = Depends()) -> dict[str, Any]:
    return await repo.insert_ingreso(data)


@app.post("/users", status_code=status.HTTP_201_CREATED, response_model=Usuarios)
async def create_user(data: CreateUsuario, repo: Repository = Depends()) -> dict[str, Any]:
    return await repo.create_user(data)


@app.patch("/users/{id}", response_model=Usuarios)
async def update_user(
    id: int,
    data: UpdateUser,
    repo: Repository = Depends(),
) -> dict[str, Any]:
    result = await repo.update_user(id, data)
    if not result:
        raise HTTPException(status_code=404, detail="Usuario no encontrado")
    return result


@app.patch("/users/{id}/profile", response_model=Usuarios)
async def update_profile(
    id: int,
    data: UpdateProfile,
    repo: Repository = Depends(),
) -> dict[str, Any]:
    result = await repo.update_profile(id, data)
    if not result:
        raise HTTPException(status_code=404, detail="Usuario no encontrado")
    return result


@app.patch("/users/{id}/password")
async def change_password(
    id: int,
    data: ChangePassword,
    repo: Repository = Depends(),
) -> dict[str, bool]:
    changed = await repo.change_password(id, data.current_password, data.new_password)
    if not changed:
        raise HTTPException(status_code=400, detail="La contraseña actual no es correcta")
    return {"ok": True}
