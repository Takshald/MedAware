# main.py
from fastapi import FastAPI, HTTPException, Request
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
from pydantic import BaseModel
from typing import Optional, List, Dict
import uvicorn
import uuid
import logging
from datetime import datetime

# Import modules
from disease_matcher import match_disease
from risk_assessment import assess_risk
from symptom_extractor import extract_symptoms, extract_symptoms_with_context
from emergency_detection import detect_emergency
from response_generator import generate_response
from general_chat import general_chat

# Configure logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Initialize FastAPI app
app = FastAPI(
    title="MedAware AI Healthcare Chatbot",
    description="Advanced AI-powered healthcare assistant with injury detection",
    version="2.0.0"
)

# CORS Configuration
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Pydantic Models
class ChatRequest(BaseModel):
    message: str
    session_id: Optional[str] = None
    user_id: Optional[str] = "anonymous"
    
class ChatResponse(BaseModel):
    status: str
    type: str
    user_input: str
    reply: str
    session_id: str
    disease: Optional[str] = None
    risk: Optional[str] = None
    confidence: Optional[int] = None
    recommendations: List[str] = []
    alert: Optional[str] = None
    emergency: bool = False
    emergency_severity: Optional[str] = None
    matched_symptoms: List[str] = []
    risk_score: Optional[int] = 0
    symptom_count: Optional[int] = 0
    all_matches: Optional[List[Dict]] = []
    advice: Optional[List[str]] = []
    remedies: Optional[List[str]] = []
    message_id: Optional[int] = None

# Simple in-memory session storage (for demo)
session_store = {}

def create_session(user_id: str) -> str:
    """Create a new chat session"""
    session_id = str(uuid.uuid4())
    session_store[session_id] = {
        "user_id": user_id,
        "created_at": datetime.now().isoformat(),
        "messages": [],
        "is_active": True
    }
    return session_id

def save_message(session_id: str, user_message: str, bot_response: str, 
                 message_type: str, disease: str = None, risk: str = None,
                 confidence: int = None, emergency: bool = False,
                 metadata: dict = None):
    """Save a message to session history"""
    if session_id not in session_store:
        session_store[session_id] = {
            "user_id": "anonymous",
            "created_at": datetime.now().isoformat(),
            "messages": [],
            "is_active": True
        }
    
    message = {
        "id": len(session_store[session_id]["messages"]) + 1,
        "timestamp": datetime.now().isoformat(),
        "user_message": user_message,
        "bot_response": bot_response,
        "type": message_type,
        "disease": disease,
        "risk": risk,
        "confidence": confidence,
        "emergency": emergency,
        "metadata": metadata or {}
    }
    session_store[session_id]["messages"].append(message)
    return message["id"]

# API Endpoints
@app.get("/")
def home():
    return {
        "message": "✅ MedAware AI Backend Running Successfully",
        "version": "2.0.0",
        "features": [
            "Disease prediction",
            "Symptom analysis",
            "Injury detection (falls, burns, cuts, fractures)",
            "Risk assessment",
            "Emergency detection",
            "Health tips",
            "General chat"
        ],
        "endpoints": {
            "/analyze": "POST - Analyze health symptoms",
            "/health": "GET - Health check",
            "/hospitals": "GET - List nearby hospitals",
            "/sessions": "GET - Get all chat sessions",
            "/session/{session_id}": "GET - Get specific session history"
        }
    }

@app.get("/health")
def health_check():
    return {"status": "healthy", "version": "2.0.0"}

@app.get("/hospitals")
def get_hospitals():
    from emergency_detection import NEARBY_HOSPITALS
    return {
        "hospitals": NEARBY_HOSPITALS,
        "emergency_contacts": {
            "ambulance": "108",
            "all_emergencies": "112",
            "police": "100",
            "fire": "101"
        }
    }

@app.post("/analyze", response_model=ChatResponse)
def analyze(request: ChatRequest):
    try:
        user_message = request.message.strip()
        
        if not user_message:
            raise HTTPException(status_code=400, detail="Message cannot be empty")
        
        # Create or use existing session
        if not request.session_id:
            session_id = create_session(request.user_id)
        else:
            session_id = request.session_id
            if session_id not in session_store:
                session_id = create_session(request.user_id)
        
        # STEP 1: Handle General Chat
        general = general_chat(user_message)
        
        if general["general"]:
            response_data = ChatResponse(
                status="success",
                type="general",
                user_input=user_message,
                reply=general["response"],
                session_id=session_id,
                disease=None,
                risk=None,
                confidence=None,
                recommendations=[],
                alert=None,
                emergency=False,
                emergency_severity=None,
                matched_symptoms=[],
                risk_score=0,
                symptom_count=0,
                all_matches=[],
                advice=[],
                remedies=[]
            )
            
            # Save to history
            message_id = save_message(
                session_id=session_id,
                user_message=user_message,
                bot_response=general["response"],
                message_type="general",
                metadata={"session_id": session_id}
            )
            response_data.message_id = message_id
            
            return response_data
        
        # STEP 2: Extract Symptoms
        symptom_context = extract_symptoms_with_context(user_message)
        symptoms = symptom_context["symptoms"]
        
        if len(symptoms) == 0:
            reply = (
                "🤔 I couldn't identify any medical symptoms.\n\n"
                "Please describe your symptoms clearly.\n\n"
                "**Example formats:**\n"
                "• I have fever and cough\n"
                "• I fell down and hurt my knee\n"
                "• I got a burn on my hand\n"
                "• I have stomach ache and cramps\n"
                "• I have chest pain\n"
                "• I feel dizzy and vomiting"
            )
            
            response_data = ChatResponse(
                status="success",
                type="general",
                user_input=user_message,
                reply=reply,
                session_id=session_id,
                disease=None,
                risk=None,
                confidence=None,
                recommendations=[],
                alert=None,
                emergency=False,
                emergency_severity=None,
                matched_symptoms=[],
                risk_score=0,
                symptom_count=0,
                all_matches=[],
                advice=[],
                remedies=[]
            )
            
            message_id = save_message(
                session_id=session_id,
                user_message=user_message,
                bot_response=reply,
                message_type="general",
                metadata={"session_id": session_id}
            )
            response_data.message_id = message_id
            
            return response_data
        
        # STEP 3: Disease Prediction
        prediction = match_disease(symptoms)
        
        # STEP 4: Risk Assessment
        risk = assess_risk(
            symptoms,
            prediction["disease"],
            user_message
        )
        
        # STEP 5: Emergency Detection
        emergency = detect_emergency(user_message, symptoms)
        
        # STEP 6: Generate Response
        if risk.get("risk") == "High" or emergency.get("action_required", False):
            emergency_response = generate_response(
                prediction["disease"],
                risk,
                emergency,
                symptoms,
                user_message
            )
            
            response_data = ChatResponse(
                status="success",
                type="emergency",
                user_input=user_message,
                reply=emergency_response["message"],
                session_id=session_id,
                disease=prediction["disease"],
                risk="High",
                confidence=prediction["confidence"],
                recommendations=emergency_response.get("advice", []),
                alert="⚠️ HIGH RISK EMERGENCY DETECTED - CALL 108",
                emergency=True,
                emergency_severity="High",
                matched_symptoms=prediction["matches"],
                risk_score=risk.get("risk_score", 90),
                symptom_count=len(symptoms),
                all_matches=prediction.get("all_matches", []),
                advice=emergency_response.get("advice", []),
                remedies=emergency_response.get("remedies", [])
            )
            
            message_id = save_message(
                session_id=session_id,
                user_message=user_message,
                bot_response=emergency_response["message"],
                message_type="emergency",
                disease=prediction["disease"],
                risk="High",
                confidence=prediction["confidence"],
                emergency=True,
                metadata={
                    "session_id": session_id,
                    "symptoms": symptoms,
                    "risk_score": risk.get("risk_score", 90)
                }
            )
            response_data.message_id = message_id
            
            return response_data
        
        # Normal Medical Response
        chatbot = generate_response(
            prediction["disease"],
            risk,
            emergency,
            symptoms,
            user_message
        )
        
        response_data = ChatResponse(
            status="success",
            type="medical",
            user_input=user_message,
            reply=chatbot.get("message", "I've analyzed your symptoms."),
            session_id=session_id,
            disease=prediction["disease"],
            risk=risk.get("risk", "Low"),
            confidence=prediction["confidence"],
            recommendations=chatbot.get("advice", []),
            alert=chatbot.get("alert", "No emergency symptoms detected."),
            emergency=emergency["emergency"],
            emergency_severity=emergency.get("severity", "None"),
            matched_symptoms=prediction["matches"],
            risk_score=risk.get("risk_score", 0),
            symptom_count=len(symptoms),
            all_matches=prediction.get("all_matches", []),
            advice=chatbot.get("advice", []),
            remedies=chatbot.get("remedies", [])
        )
        
        # Add recommendations from risk assessment
        if risk.get("recommendations"):
            response_data.recommendations.extend(risk["recommendations"])
        
        # Add disease-specific advice
        if chatbot.get("advice_section"):
            response_data.recommendations.extend(chatbot["advice_section"]["items"])
        
        message_id = save_message(
            session_id=session_id,
            user_message=user_message,
            bot_response=chatbot.get("message", "I've analyzed your symptoms."),
            message_type="medical",
            disease=prediction["disease"],
            risk=risk.get("risk", "Low"),
            confidence=prediction["confidence"],
            emergency=emergency["emergency"],
            metadata={
                "session_id": session_id,
                "symptoms": symptoms,
                "risk_score": risk.get("risk_score", 0)
            }
        )
        response_data.message_id = message_id
        
        return response_data
        
    except Exception as e:
        logger.error(f"Error processing request: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Error processing request: {str(e)}")

@app.get("/sessions")
def get_sessions(user_id: str = "anonymous"):
    """Get all chat sessions for a user"""
    sessions = []
    for session_id, data in session_store.items():
        if data.get("user_id") == user_id:
            sessions.append({
                "session_id": session_id,
                "start_time": data.get("created_at"),
                "end_time": None,
                "is_active": data.get("is_active", True),
                "message_count": len(data.get("messages", []))
            })
    return {
        "user_id": user_id,
        "sessions": sessions,
        "total": len(sessions)
    }

@app.get("/session/{session_id}")
def get_session(session_id: str, limit: int = 50):
    """Get chat history for a specific session"""
    if session_id not in session_store:
        raise HTTPException(status_code=404, detail="Session not found")
    
    session_data = session_store[session_id]
    messages = session_data.get("messages", [])[-limit:]
    
    return {
        "session_id": session_id,
        "messages": messages,
        "total": len(session_data.get("messages", []))
    }

if __name__ == "__main__":
    uvicorn.run(
        "main:app",
        host="0.0.0.0",
        port=8000,
        reload=True,
        log_level="info"
    )