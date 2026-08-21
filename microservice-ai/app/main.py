from fastapi import FastAPI

app = FastAPI(title="Motor de Visión Artificial - Escáner de Inventario")

@app.get("/")
def health_check():
    return {
        "status": "online", 
        "message": "Microservicio de IA con YOLOv8 listo para procesar imágenes."
    }