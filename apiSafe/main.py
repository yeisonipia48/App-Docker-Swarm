import logging

from schemas import Usuarios, CreateIngreso, Ingresos, UpdateUser, Roles, CreateUsuario
from repository import Repository, get_con
from fastapi import FastAPI, Depends, status, HTTPException, Request
from fastapi.middleware.cors import CORSMiddleware
from typing import List, AsyncGenerator, Any
from contextlib import asynccontextmanager
from alembicApi import models
from sqlalchemy import text
from slowapi import Limiter, _rate_limit_exceeded_handler
from slowapi.util import get_remote_address
from slowapi.errors import RateLimitExceeded

@asynccontextmanager
async def lifespan(app: FastAPI) -> AsyncGenerator[None, None]:
    try:
        async with get_con().get_session() as conn:
            await conn.execute(text("SELECT 1")) #CONSULTA PARA VERIFICAR CONEXION
        print(" Conexión establecida exitosamente.")
    except Exception as e:
        print(f" Error crítico conectando : {e}")
        raise e
    
    yield
    await get_con().engine.dispose()

# Inicializamos el limitador de peticiones por IP RATE LIMITER
limiter = Limiter(key_func=get_remote_address)

app = FastAPI(lifespan=lifespan)

# Registrar el limitador dentro del estado de FastAPI
app.state.limiter = limiter
app.add_exception_handler(RateLimitExceeded, _rate_limit_exceeded_handler)

# Configurar logs para depuración
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("app")

"""origins = [
    "https://fwd-brick-printable-varies.trycloudflare.com",
    "http://localhost:3000",
]"""

app.add_middleware(
    CORSMiddleware,
    #allow_origins=origins,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

@app.get("/users", response_model=List[Usuarios])
@limiter.limit("5/minute")  # Limita a 5 peticiones por minuto por IP

async def users(request: Request, repo: Repository = Depends()) -> List[dict[str, Any]]:
    return await repo.get_all()

@app.get('/ingresos', response_model=List[Ingresos])
async def get_ingresos(repo: Repository = Depends()) -> List[dict[str, Any]]:
    return await repo.get_ingresos()

@app.get('/roles', response_model=List[Roles])
async def roles(repo: Repository = Depends()) -> List[models.Roles]:
    return await repo.get_roles()

@app.post('/ingresos', status_code=status.HTTP_201_CREATED, response_model=CreateIngreso)
async def ingresos(data : CreateIngreso,repo:Repository = Depends()) -> models.Ingresos:
    return await repo.insert_ingreso(data)

@app.post('/users', status_code=status.HTTP_201_CREATED, response_model=CreateUsuario)
async def create_user(data: CreateUsuario, repo: Repository = Depends()) -> models.Usuarios:
    return await repo.create_user(data)

@app.patch('/users/{id}', response_model=UpdateUser)
async def update_user(id: int, data: UpdateUser, repo: Repository = Depends()) -> models.Usuarios | None:
    result = await repo.update_user(id, data)
    if not result:
        raise HTTPException(status_code=404, detail="Usuario no encontrado")
    return result
    
