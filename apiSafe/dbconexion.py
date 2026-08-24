from sqlalchemy.ext.asyncio import create_async_engine, async_sessionmaker, AsyncSession
from contextlib import asynccontextmanager
from typing import AsyncGenerator

class Conexion:
    def __init__(self, host:str, user:str, password:str, database:str) -> None:
        self.host = host
        self.user = user
        self.password = password
        self.database = database
        self.engine = create_async_engine(
            f'mysql+aiomysql://{user}:{password}@{host}/{database}',
            pool_size=10,        # Conexiones base abiertas por cada réplica de tu Swarm
            max_overflow=5,      # Conexiones temporales extra para picos de tráfico
            pool_recycle=1800,   # Recicla conexiones cada 30 min (evita 'MySQL server has gone away')
            pool_pre_ping=True,
        )
        self.async_session_maker = async_sessionmaker(
            bind=self.engine,
            expire_on_commit=False
        )

    @asynccontextmanager
    async def get_session(self) -> AsyncGenerator[AsyncSession, None]:
        async with self.async_session_maker() as session:
            try:
                yield session
            except Exception:
                await session.rollback()
                raise 

        
    
                
