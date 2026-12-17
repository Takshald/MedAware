# disease_matcher.py
import re
from difflib import get_close_matches

# Comprehensive disease database with symptoms
DISEASES = {
    "Common Cold": [
        "cough", "runny nose", "sore throat", "sneezing", 
        "mild fever", "congestion", "watery eyes"
    ],
    
    "Viral Fever": [
        "fever", "headache", "body pain", "fatigue", 
        "chills", "loss of appetite", "weakness"
    ],
    
    "Influenza": [
        "fever", "cough", "headache", "fatigue", 
        "body pain", "chills", "sore throat", "runny nose"
    ],
    
    "COVID-19": [
        "fever", "cough", "loss of smell", "loss of taste", 
        "shortness of breath", "fatigue", "sore throat", 
        "headache", "body pain", "diarrhea"
    ],
    
    "Food Poisoning": [
        "vomiting", "diarrhea", "nausea", "abdominal pain",
        "fever", "dehydration", "stomach cramps"
    ],
    
    "Migraine": [
        "headache", "dizziness", "nausea", "sensitivity to light",
        "sensitivity to sound", "vomiting", "vision changes"
    ],
    
    "Dengue": [
        "high fever", "severe headache", "joint pain", "muscle pain",
        "skin rash", "bleeding gums", "fatigue", "nausea"
    ],
    
    "Malaria": [
        "fever", "chills", "sweating", "headache", 
        "vomiting", "muscle pain", "fatigue"
    ],
    
    "Typhoid": [
        "high fever", "headache", "abdominal pain", "constipation",
        "loss of appetite", "weakness", "diarrhea"
    ],
    
    "Pneumonia": [
        "cough", "fever", "shortness of breath", "chest pain",
        "fatigue", "phlegm", "chills", "sweating"
    ],
    
    "Bronchitis": [
        "cough", "phlegm", "fatigue", "shortness of breath",
        "chest discomfort", "fever", "chills"
    ],
    
    "Allergic Reaction": [
        "sneezing", "runny nose", "itchy eyes", "skin rash",
        "hives", "swelling", "shortness of breath"
    ],
    
    "Gastroenteritis": [
        "diarrhea", "vomiting", "nausea", "abdominal pain",
        "fever", "dehydration"
    ],
    
    "Urinary Tract Infection": [
        "frequent urination", "painful urination", "lower abdominal pain",
        "fever", "urine odor", "blood in urine"
    ],
    
    "Stress and Anxiety": [
        "headache", "fatigue", "dizziness", "chest pain",
        "rapid heartbeat", "sweating", "trembling"
    ],
    
    # Injury related conditions
    "Minor Fall Injury": [
        "fell down", "fall", "bruise", "swelling", 
        "pain", "soreness", "sprain", "twisted ankle"
    ],
    
    "Burn Injury": [
        "burn", "blister", "redness", "pain", 
        "swelling", "skin peeling", "scald"
    ],
    
    "Cut/Wound": [
        "cut", "bleeding", "wound", "laceration", 
        "scratch", "abrasion", "gash", "injury"
    ],
    
    "Stomach Ache": [
        "stomach ache", "abdominal pain", "cramps", "gas",
        "bloating", "indigestion", "acidity", "heartburn"
    ],
    
    "Fracture": [
        "broken bone", "fracture", "severe pain", "swelling",
        "deformity", "cannot move", "bruising"
    ],
    
    "Head Injury": [
        "head injury", "concussion", "dizziness", "confusion",
        "headache", "nausea", "memory loss", "blurred vision"
    ],
    
    "Muscle Strain": [
        "muscle pull", "sprain", "strain", "pain", 
        "swelling", "limited movement", "muscle spasm"
    ],
    
    "Deep Cut": [
        "deep cut", "severe bleeding", "gash", "laceration",
        "wound", "stitches needed", "penetrating injury"
    ]
}

def match_disease(symptoms, use_fuzzy=True):
    """
    Match symptoms against disease database with fuzzy matching support
    
    Args:
        symptoms: List of extracted symptoms
        use_fuzzy: Enable fuzzy matching for symptom names
    
    Returns:
        dict: Disease prediction results
    """
    if not symptoms:
        return {
            "disease": "Unknown",
            "confidence": 0,
            "matches": [],
            "match_count": 0,
            "all_matches": []
        }
    
    # Clean and normalize symptoms
    cleaned_symptoms = [s.lower().strip() for s in symptoms]
    
    disease_scores = {}
    disease_matches = {}
    
    for disease, disease_symptoms in DISEASES.items():
        matches = []
        score = 0
        
        for user_symptom in cleaned_symptoms:
            # Direct match
            if user_symptom in disease_symptoms:
                matches.append(user_symptom)
                score += 1
                continue
            
            # Fuzzy matching for similar symptoms
            if use_fuzzy:
                close_matches = get_close_matches(
                    user_symptom, 
                    disease_symptoms, 
                    n=1, 
                    cutoff=0.7
                )
                if close_matches:
                    matches.append(f"{user_symptom} (similar to {close_matches[0]})")
                    score += 0.7
        
        if score > 0:
            disease_scores[disease] = score
            disease_matches[disease] = matches
    
    if not disease_scores:
        return {
            "disease": "Unknown",
            "confidence": 0,
            "matches": [],
            "match_count": 0,
            "all_matches": []
        }
    
    # Sort diseases by score
    sorted_diseases = sorted(
        disease_scores.items(), 
        key=lambda x: x[1], 
        reverse=True
    )
    
    best_disease = sorted_diseases[0][0]
    best_score = sorted_diseases[0][1]
    confidence = 0
    
    # Calculate confidence with weighting
    if best_disease in DISEASES:
        total_symptoms = len(DISEASES[best_disease])
        confidence = min(round((best_score / total_symptoms) * 100), 95)
        
        # If score is high but symptoms count is low, adjust confidence
        if len(cleaned_symptoms) < 2 and confidence > 70:
            confidence = min(confidence, 70)
        
        # Check if multiple high confidence matches
        if len(sorted_diseases) > 1 and sorted_diseases[1][1] > 0.7 * best_score:
            confidence = min(confidence, 75)
    
    # Prepare similar diseases for recommendations
    all_matches = [
        {"disease": d, "score": round((s / len(DISEASES.get(d, [])) * 100), 2)}
        for d, s in sorted_diseases[:3] if d != best_disease
    ]
    
    return {
        "disease": best_disease,
        "confidence": confidence,
        "matches": disease_matches.get(best_disease, []),
        "match_count": int(best_score),
        "all_matches": all_matches
    }

def get_disease_severity(disease):
    """Get severity level for a disease"""
    severe_diseases = ["COVID-19", "Pneumonia", "Dengue", "Malaria", "Typhoid", 
                       "Fracture", "Head Injury", "Deep Cut"]
    moderate_diseases = ["Influenza", "Viral Fever", "Bronchitis", "Gastroenteritis",
                         "Burn Injury", "Cut/Wound", "Stomach Ache"]
    minor_diseases = ["Minor Fall Injury", "Muscle Strain"]
    
    if disease in severe_diseases:
        return "High"
    elif disease in moderate_diseases:
        return "Medium"
    elif disease in minor_diseases:
        return "Low"
    else:
        return "Low"

def get_symptom_count_from_message(message, symptoms_list):
    """Count how many symptoms from the list appear in the message"""
    message_lower = message.lower()
    count = 0
    found = []
    for symptom in symptoms_list:
        if symptom in message_lower:
            count += 1
            found.append(symptom)
    return count, found