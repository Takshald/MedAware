from datetime import datetime
from typing import Optional, List, Dict
import sqlite3
import json
from pathlib import Path

# Database setup
DB_PATH = Path("chat_history.db")

def init_database():
    """Initialize the chat history database"""
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    # Create chat sessions table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS chat_sessions (
            session_id TEXT PRIMARY KEY,
            user_id TEXT,
            start_time TIMESTAMP,
            end_time TIMESTAMP,
            is_active INTEGER DEFAULT 1,
            metadata TEXT
        )
    ''')
    
    # Create chat messages table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS chat_messages (
            message_id INTEGER PRIMARY KEY AUTOINCREMENT,
            session_id TEXT,
            user_message TEXT,
            bot_response TEXT,
            message_type TEXT,
            disease TEXT,
            risk TEXT,
            confidence INTEGER,
            emergency INTEGER,
            timestamp TIMESTAMP,
            metadata TEXT,
            FOREIGN KEY (session_id) REFERENCES chat_sessions(session_id)
        )
    ''')
    
    # Create feedback table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS chat_feedback (
            feedback_id INTEGER PRIMARY KEY AUTOINCREMENT,
            message_id INTEGER,
            rating INTEGER,
            comment TEXT,
            timestamp TIMESTAMP,
            FOREIGN KEY (message_id) REFERENCES chat_messages(message_id)
        )
    ''')
    
    conn.commit()
    conn.close()

def create_session(user_id: str = "anonymous", metadata: Dict = None) -> str:
    """Create a new chat session"""
    import uuid
    session_id = str(uuid.uuid4())
    
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    cursor.execute('''
        INSERT INTO chat_sessions (session_id, user_id, start_time, is_active, metadata)
        VALUES (?, ?, ?, ?, ?)
    ''', (session_id, user_id, datetime.now(), 1, json.dumps(metadata or {})))
    
    conn.commit()
    conn.close()
    return session_id

def save_message(session_id: str, user_message: str, bot_response: str, 
                 message_type: str = "medical", disease: str = None, 
                 risk: str = None, confidence: int = None, 
                 emergency: bool = False, metadata: Dict = None):
    """Save a chat message to history"""
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    cursor.execute('''
        INSERT INTO chat_messages 
        (session_id, user_message, bot_response, message_type, disease, 
         risk, confidence, emergency, timestamp, metadata)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ''', (session_id, user_message, bot_response, message_type, disease,
          risk, confidence, 1 if emergency else 0, datetime.now(), 
          json.dumps(metadata or {})))
    
    conn.commit()
    conn.close()

def get_session_history(session_id: str, limit: int = 50) -> List[Dict]:
    """Get chat history for a session"""
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    cursor.execute('''
        SELECT user_message, bot_response, message_type, disease, risk, 
               confidence, emergency, timestamp
        FROM chat_messages
        WHERE session_id = ?
        ORDER BY timestamp DESC
        LIMIT ?
    ''', (session_id, limit))
    
    rows = cursor.fetchall()
    conn.close()
    
    history = []
    for row in rows:
        history.append({
            "user_message": row[0],
            "bot_response": row[1],
            "message_type": row[2],
            "disease": row[3],
            "risk": row[4],
            "confidence": row[5],
            "emergency": bool(row[6]),
            "timestamp": row[7]
        })
    
    return history

def get_all_sessions(user_id: str = "anonymous") -> List[Dict]:
    """Get all sessions for a user"""
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    cursor.execute('''
        SELECT session_id, start_time, end_time, is_active
        FROM chat_sessions
        WHERE user_id = ?
        ORDER BY start_time DESC
    ''', (user_id,))
    
    rows = cursor.fetchall()
    conn.close()
    
    sessions = []
    for row in rows:
        # Get message count for each session
        conn = sqlite3.connect(DB_PATH)
        cursor = conn.cursor()
        cursor.execute('''
            SELECT COUNT(*) FROM chat_messages WHERE session_id = ?
        ''', (row[0],))
        count = cursor.fetchone()[0]
        conn.close()
        
        sessions.append({
            "session_id": row[0],
            "start_time": row[1],
            "end_time": row[2],
            "is_active": bool(row[3]),
            "message_count": count
        })
    
    return sessions

def save_feedback(message_id: int, rating: int, comment: str = None):
    """Save user feedback for a message"""
    conn = sqlite3.connect(DB_PATH)
    cursor = conn.cursor()
    
    cursor.execute('''
        INSERT INTO chat_feedback (message_id, rating, comment, timestamp)
        VALUES (?, ?, ?, ?)
    ''', (message_id, rating, comment, datetime.now()))
    
    conn.commit()
    conn.close()

def export_session(session_id: str, format: str = "json") -> str:
    """Export chat session in specified format"""
    import json
    from datetime import datetime
    
    history = get_session_history(session_id, limit=1000)
    
    if format == "json":
        export_data = {
            "session_id": session_id,
            "export_date": datetime.now().isoformat(),
            "messages": history
        }
        return json.dumps(export_data, indent=2)
    elif format == "text":
        export_text = f"Chat Session: {session_id}\n"
        export_text += f"Export Date: {datetime.now().isoformat()}\n"
        export_text += "=" * 50 + "\n\n"
        
        for msg in reversed(history):
            export_text += f"User: {msg['user_message']}\n"
            export_text += f"Bot: {msg['bot_response']}\n"
            export_text += f"Type: {msg['message_type']}"
            if msg['disease']:
                export_text += f" | Disease: {msg['disease']}"
            if msg['risk']:
                export_text += f" | Risk: {msg['risk']}"
            export_text += f"\nTime: {msg['timestamp']}\n"
            export_text += "-" * 30 + "\n"
        
        return export_text
    
    return ""

# Initialize database on import
init_database()