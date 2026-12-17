# emergency_detection.py
import re

# Comprehensive emergency symptoms with severity levels
EMERGENCY_SYMPTOMS = [
    "chest pain", "shortness of breath", "difficulty breathing",
    "unconscious", "heavy bleeding", "seizure", "stroke",
    "heart attack", "severe pain", "paralysis", "confusion",
    "slurred speech", "vision loss", "severe headache",
    "numbness", "burn", "poisoning", "overdose", "allergic reaction",
    "anaphylaxis", "asthma attack", "choking", "breathlessness",
    "can't breathe", "stopped breathing", "not breathing"
]

# Emergency phrases with higher priority
EMERGENCY_PHRASES = {
    "call 108": 10,
    "call ambulance": 10,
    "emergency": 9,
    "critical": 9,
    "severe": 8,
    "urgent": 8,
    "immediate": 7,
    "can't breathe": 10,
    "not breathing": 10,
    "heart attack": 10,
    "stroke": 10,
    "unconscious": 10
}

# Nearby hospitals database
NEARBY_HOSPITALS = [
    {
        "name": "AIIMS",
        "type": "Government Hospital",
        "services": "24/7 Emergency, ICU, Trauma Center",
        "contact": "011-26588500"
    },
    {
        "name": "Apollo Hospitals",
        "type": "Private Hospital",
        "services": "24/7 Emergency, Cardiology, Neurology",
        "contact": "1860-500-7788"
    },
    {
        "name": "Fortis Hospital",
        "type": "Private Hospital",
        "services": "24/7 Emergency, Surgery, ICU",
        "contact": "1800-102-0202"
    },
    {
        "name": "Government Medical College Hospital",
        "type": "Government Hospital",
        "services": "24/7 Emergency, All Departments",
        "contact": "Local Directory"
    },
    {
        "name": "Community Health Center",
        "type": "Government Hospital",
        "services": "24/7 Emergency, Primary Care",
        "contact": "Local Directory"
    }
]

def detect_emergency(user_message, symptoms):
    """
    Detect emergency situations with priority scoring
    
    Args:
        user_message: User's full message
        symptoms: Extracted symptoms list
    
    Returns:
        dict: Emergency detection results with clean formatting
    """
    message = user_message.lower()
    
    detected_symptoms = []
    emergency_score = 0
    emergency_reason = []
    
    # Check emergency symptoms in message
    for symptom in EMERGENCY_SYMPTOMS:
        if symptom in message and symptom not in detected_symptoms:
            detected_symptoms.append(symptom)
            emergency_score += 5
            emergency_reason.append(f"⚠️ {symptom.upper()}")
    
    # Check extracted symptoms
    for symptom in symptoms:
        if symptom in EMERGENCY_SYMPTOMS and symptom not in detected_symptoms:
            detected_symptoms.append(symptom)
            emergency_score += 5
            emergency_reason.append(f"⚠️ {symptom.upper()}")
    
    # Check emergency phrases with scoring
    for phrase, weight in EMERGENCY_PHRASES.items():
        if phrase in message:
            emergency_score += weight
            if phrase not in emergency_reason:
                emergency_reason.append(f"🔴 {phrase.upper()} mentioned")
    
    # Severity assessment
    severity_level = "Low"
    if emergency_score >= 15:
        severity_level = "High"
    elif emergency_score >= 8:
        severity_level = "Medium"
    
    # Generate clean formatted hospital list
    hospitals_list = ""
    for hospital in NEARBY_HOSPITALS:
        hospitals_list += f"⚠️ **{hospital['name']}**\n"
        hospitals_list += f"⚠️ **Type:** {hospital['type']}\n"
        hospitals_list += f"⚠️ **Services:** {hospital['services']}\n"
        hospitals_list += f"⚠️ **Contact:** {hospital['contact']}\n\n"
    
    # Generate emergency steps
    emergency_steps = (
        "⚠️ **EMERGENCY STEPS:**\n"
        "⚠️ **Call 108 immediately** - tell them you're having a medical emergency\n"
        "⚠️ **Go to the nearest emergency room NOW** - don't wait\n"
        "⚠️ **If you can't drive, call for an ambulance**\n"
        "⚠️ **DO NOT drive yourself** - get help\n"
        "⚠️ **Stay with someone if possible**\n"
        "⚠️ **Do NOT take any medication without medical supervision**\n"
        "⚠️ **Keep emergency contacts ready**\n"
        "⚠️ **DO NOT DELAY - EVERY MINUTE MATTERS IN AN EMERGENCY!**"
    )
    
    # Generate appropriate response based on severity
    if severity_level == "High":
        response = (
            "# Emergency Warning\n\n"
            "⚠️ **IMMEDIATE MEDICAL EMERGENCY DETECTED!**\n"
            f"⚠️ **Detected Symptoms:** {', '.join(detected_symptoms)}\n"
            "⚠️ **CRITICAL - IMMEDIATE ACTION REQUIRED:**\n"
            "⚠️ **CALL EMERGENCY SERVICES NOW:**\n"
            "⚠️ **108** - Ambulance & Emergency Services\n"
            "⚠️ **112** - All-in-One Emergency Number\n"
            "⚠️ **NEARBY HOSPITALS WITH EMERGENCY SERVICES:**\n\n"
            f"{hospitals_list}"
            f"{emergency_steps}"
        )
    elif severity_level == "Medium":
        response = (
            "# Urgent Warning\n\n"
            "⚠️ **URGENT MEDICAL ATTENTION NEEDED**\n"
            f"⚠️ **Detected Symptoms:** {', '.join(detected_symptoms)}\n"
            "⚠️ **Immediate Actions Required:**\n"
            "⚠️ **Call 108** for ambulance services\n"
            "⚠️ **Visit the nearest emergency room**\n"
            "⚠️ **Don't delay seeking medical care**\n\n"
            "⚠️ **NEARBY HOSPITALS:**\n\n"
            f"{hospitals_list}"
            "⚠️ **DO NOT DELAY - SEEK MEDICAL HELP IMMEDIATELY!**"
        )
    else:
        if detected_symptoms:
            response = (
                "# Medical Advisory\n\n"
                "⚠️ **Medical Attention Recommended**\n"
                f"⚠️ **Detected Symptoms:** {', '.join(detected_symptoms)}\n"
                "⚠️ **Recommended Actions:**\n"
                "⚠️ **Consult a healthcare professional**\n"
                "⚠️ **Monitor your symptoms**\n"
                "⚠️ **Visit a clinic if symptoms persist**\n"
                "⚠️ **Call 108 if condition worsens**\n\n"
                "⚠️ **Nearby Hospitals:**\n\n"
                f"{hospitals_list}"
            )
        else:
            response = "✅ No emergency symptoms detected. Continue with regular health monitoring."
    
    return {
        "emergency": severity_level in ["High", "Medium"],
        "severity": severity_level,
        "detected": detected_symptoms,
        "score": emergency_score,
        "message": response,
        "reasons": emergency_reason,
        "action_required": severity_level == "High",
        "hospitals": NEARBY_HOSPITALS
    }