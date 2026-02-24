from sqlalchemy import create_engine
from contextlib import contextmanager

class Conexion:
    def __init__(self, host:str, user:str, password:str, database:str):
        self.__host = host
        self.__user = user
        self.__password = password
        self.__database = database
        self.engine = create_engine(
            f'mysql+pymysql://{self.__user}:{self.__password}@{self.__host}/{self.__database}'
        )
        
    @contextmanager
    def conexion(self):
        with self.engine.begin() as con:
            yield con
                
