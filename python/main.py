from fastapi import FastAPI

app = FastAPI()

@app.get("/test")
def bruh():
    return {"message": "Hello World", "status": "success"}
    


