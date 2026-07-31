from schemas import Usuarios, CreateIngreso, Ingresos, UpdateUser, Roles, CreateUsuario
from repository import Repository, get_con
from fastapi import FastAPI, Depends, status, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from typing import List, AsyncGenerator, Any
from contextlib import asynccontextmanager
from alembicApi import models


@asynccontextmanager
async def lifespan(app: FastAPI) -> AsyncGenerator[None, None]:
    yield
    await get_con().engine.dispose()

app = FastAPI(lifespan=lifespan)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

@app.get("/users", response_model=List[Usuarios])
async def users(repo: Repository = Depends()) -> List[dict[str, Any]]:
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
    
