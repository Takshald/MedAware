# symptom_extractor.py
import re
import spacy
from collections import Counter

# Load spaCy model with fallback
try:
    nlp = spacy.load("en_core_web_sm")
except OSError:
    import subprocess
    subprocess.run(["python", "-m", "spacy", "download", "en_core_web_sm"])
    nlp = spacy.load("en_core_web_sm")

# Comprehensive symptom dictionary with variations
SYMPTOM_VARIATIONS = {
    "fever": ["fever", "high temperature", "feverish", "hot", "temperature"],
    "cough": ["cough", "coughing", "coughs", "coughing"],
    "cold": ["cold", "runny nose", "sniffles", "stuffy nose"],
    "headache": ["headache", "head pain", "migraine", "head ache"],
    "vomiting": ["vomiting", "vomit", "throwing up", "nausea"],
    "nausea": ["nausea", "nauseous", "queasy", "sick to stomach"],
    "diarrhea": ["diarrhea", "loose motion", "stomach upset", "loose stools"],
    "fatigue": ["fatigue", "tired", "exhausted", "weakness", "lethargy"],
    "dizziness": ["dizziness", "dizzy", "lightheaded", "vertigo"],
    "chest pain": ["chest pain", "chest tightness", "heart pain", "chest discomfort"],
    "shortness of breath": ["shortness of breath", "breathless", "difficulty breathing", "breathing trouble"],
    "sore throat": ["sore throat", "throat pain", "scratchy throat", "throat irritation"],
    "body pain": ["body pain", "body ache", "muscle pain", "joint pain", "myalgia"],
    "loss of smell": ["loss of smell", "can't smell", "no smell", "anosmia"],
    "loss of taste": ["loss of taste", "can't taste", "no taste", "ageusia"],
    "chills": ["chills", "shivering", "cold feeling", "rigors"],
    "sweating": ["sweating", "sweats", "perspiring", "night sweats"],
    "rash": ["rash", "skin rash", "hives", "eruption"],
    "itching": ["itching", "itchy", "itch", "pruritus"],
    "swelling": ["swelling", "swollen", "inflamed", "edema"],
    "bleeding": ["bleeding", "blood", "haemorrhage", "hemorrhage"],
    "unconscious": ["unconscious", "fainted", "passed out", "blacked out"],
    "seizure": ["seizure", "convulsion", "fit", "epilepsy"],
    "stroke": ["stroke", "paralysis", "numbness", "hemiplegia"],
    "allergy": ["allergy", "allergic", "reaction", "allergen"],
    "infection": ["infection", "infected", "infectious"],
    "dehydration": ["dehydration", "dehydrated", "thirsty"],
    "anxiety": ["anxiety", "anxious", "panic", "nervous"],
    "depression": ["depression", "depressed", "sad", "low mood"],
    "sleep issues": ["insomnia", "can't sleep", "sleep issues", "sleepless"],
    "appetite loss": ["loss of appetite", "don't feel like eating", "anorexia"],
    "weight loss": ["weight loss", "losing weight", "underweight"],
    "vision": ["blurred vision", "vision problems", "can't see", "visual disturbance"],
    "ear": ["ear pain", "earache", "ringing ears", "tinnitus"],
    "stomach": ["stomach pain", "abdominal pain", "stomach ache", "belly pain"],
    "burn": ["burn", "burning", "scald", "thermal injury"],
    "cut": ["cut", "wound", "laceration", "gash", "scratch"],
    "fall": ["fell down", "fall", "tripped", "slipped"],
    "bruise": ["bruise", "bruising", "contusion", "black and blue"]
}

# Reverse mapping for faster lookup
SYMPTOM_MAP = {}
for main_symptom, variations in SYMPTOM_VARIATIONS.items():
    for variation in variations:
        SYMPTOM_MAP[variation] = main_symptom

def extract_symptoms(text):
    """
    Extract symptoms from text using NLP and pattern matching
    
    Args:
        text: User input text
    
    Returns:
        list: Detected symptoms
    """
    text = text.lower().strip()
    
    # Process with spaCy for better NLP
    doc = nlp(text)
    
    detected = []
    detection_scores = Counter()
    
    # 1. Direct symptom matching with variations
    for phrase, main_symptom in SYMPTOM_MAP.items():
        if phrase in text:
            detection_scores[main_symptom] += 1
            if main_symptom not in detected:
                detected.append(main_symptom)
    
    # 2. NLP-based detection (lemmatization, phrases)
    for token in doc:
        token_text = token.lemma_.lower()
        for symptom, variations in SYMPTOM_VARIATIONS.items():
            if token_text in variations and symptom not in detected:
                detection_scores[symptom] += 0.5
                if detection_scores[symptom] >= 1:
                    detected.append(symptom)
    
    # 3. Pattern detection for common phrases
    patterns = {
        "i have a": ["fever", "cough", "headache", "cold"],
        "i feel": ["fatigue", "dizziness", "nausea", "weakness"],
        "my body": ["body pain", "fatigue", "weakness"],
        "hard to": ["shortness of breath"],
        "i got": ["burn", "cut", "fall", "bruise"],
        "i had": ["vomiting", "diarrhea", "fever"],
        "suffering from": ["fever", "cough", "headache", "pain"]
    }
    
    for pattern, symptoms_list in patterns.items():
        if pattern in text:
            for symptom in symptoms_list:
                if symptom not in detected:
                    detected.append(symptom)
    
    # 4. Remove duplicates while preserving order
    seen = set()
    unique_symptoms = []
    for symptom in detected:
        if symptom not in seen:
            seen.add(symptom)
            unique_symptoms.append(symptom)
    
    return unique_symptoms

def extract_symptoms_with_context(text):
    """Extract symptoms with additional context and metadata"""
    symptoms = extract_symptoms(text)
    
    # Add severity hints
    severity_hints = {
        "severe": 3,
        "mild": 1,
        "moderate": 2,
        "extreme": 3,
        "unbearable": 3,
        "slight": 1,
        "occasional": 1,
        "frequent": 2,
        "constant": 3,
        "bad": 2,
        "terrible": 3,
        "sharp": 2,
        "dull": 1
    }
    
    severity = 0
    for hint, weight in severity_hints.items():
        if hint in text.lower():
            severity = max(severity, weight)
    
    return {
        "symptoms": symptoms,
        "count": len(symptoms),
        "severity": severity,
        "severity_level": ["Mild", "Moderate", "Severe"][severity - 1] if severity > 0 and severity <= 3 else "Unknown",
        "has_symptoms": len(symptoms) > 0
    }