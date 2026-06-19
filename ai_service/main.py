from fastapi import FastAPI, UploadFile, File, Form, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import os
import shutil

# Import modules
from recommender import get_hybrid_book_recommendations, get_paper_recommendations
from chatbot import generate_chatbot_response
from semantic_search import semantic_search_books, semantic_search_papers
from predictive_analytics import train_and_predict_late_return
from ocr_scanner import scan_book_cover

app = FastAPI(
    title="Hybrid AI-Based Recommendation and NLP Chatbot Framework for Smart Academic Libraries",
    description="Python FastAPI Microservice supplying AI, ML, NLP, and OCR features to the Laravel web portal.",
    version="1.0"
)

# Pydantic Schemas
class BookRecommendRequest(BaseModel):
    user_id: int
    user_interests: List[str]
    books: List[dict]
    borrowings: List[dict]
    top_n: Optional[int] = 5

class PaperRecommendRequest(BaseModel):
    user_id: int
    user_dept: str
    papers: List[dict]
    downloads: List[dict]
    top_n: Optional[int] = 5

class ChatbotRequest(BaseModel):
    query: str
    user_id: Optional[int] = None

class BookSearchRequest(BaseModel):
    query: str
    books: List[dict]
    top_n: Optional[int] = 5

class PaperSearchRequest(BaseModel):
    query: str
    papers: List[dict]
    top_n: Optional[int] = 5

class LateReturnRequest(BaseModel):
    borrow_history: List[dict]
    student_profile: dict
    current_borrowing: dict
    all_students: List[dict]


# Endpoints
@app.get("/")
def read_root():
    return {"status": "online", "message": "FastAPI Library AI microservice is running."}


@app.post("/recommend/books")
def recommend_books(req: BookRecommendRequest):
    try:
        recs = get_hybrid_book_recommendations(
            user_id=req.user_id,
            user_interests=req.user_interests,
            books_list=req.books,
            borrowings_list=req.borrowings,
            top_n=req.top_n
        )
        return {"success": True, "recommendations": recs}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/recommend/papers")
def recommend_papers(req: PaperRecommendRequest):
    try:
        recs = get_paper_recommendations(
            user_id=req.user_id,
            user_dept=req.user_dept,
            papers_list=req.papers,
            downloads_list=req.downloads,
            top_n=req.top_n
        )
        return {"success": True, "recommendations": recs}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/chatbot")
def chat(req: ChatbotRequest):
    try:
        response = generate_chatbot_response(
            query=req.query,
            user_id=req.user_id
        )
        return {"success": True, "data": response}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/search/books")
def search_books(req: BookSearchRequest):
    try:
        results = semantic_search_books(
            query=req.query,
            books_list=req.books,
            top_n=req.top_n
        )
        return {"success": True, "results": results}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/search/papers")
def search_papers(req: PaperSearchRequest):
    try:
        results = semantic_search_papers(
            query=req.query,
            papers_list=req.papers,
            top_n=req.top_n
        )
        return {"success": True, "results": results}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/predict/late-return")
def predict_late_return(req: LateReturnRequest):
    try:
        result = train_and_predict_late_return(
            borrow_history=req.borrow_history,
            student_profile=req.student_profile,
            current_borrowing=req.current_borrowing,
            all_students=req.all_students
        )
        return {"success": True, "prediction": result}
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/ocr")
def ocr_scan(file: UploadFile = File(...)):
    # Save uploaded file temporarily
    temp_dir = "temp_uploads"
    os.makedirs(temp_dir, exist_ok=True)
    
    file_path = os.path.join(temp_dir, file.filename)
    try:
        with open(file_path, "wb") as buffer:
            shutil.copyfileobj(file.file, buffer)
            
        result = scan_book_cover(file_path)
        
        # Clean up file
        os.remove(file_path)
        
        return {"success": True, "data": result}
    except Exception as e:
        if os.path.exists(file_path):
            os.remove(file_path)
        raise HTTPException(status_code=500, detail=str(e))

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main:app", host="0.0.0.0", port=8001, reload=True)
