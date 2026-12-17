# risk_assessment.py
import re

# Risk factors and their weights
RISK_FACTORS = {
    "age": {"elderly": 20, "child": 10, "adult": 5},
    "chronic_conditions": {
        "diabetes": 15, "heart disease": 20, "hypertension": 10,
        "asthma": 15, "kidney": 15, "cancer": 25
    },
    "lifestyle": {
        "smoking": 15, "alcohol": 10, "obesity": 10,
        "sedentary": 5, "high stress": 10
    }
}

def assess_risk(symptoms, disease, user_message):
    """
    Enhanced risk assessment with multiple factors
    
    Args:
        symptoms: List of symptoms
        disease: Predicted disease
        user_message: Original user message
    
    Returns:
        dict: Risk assessment results with detailed breakdown
    """
    # Initialize risk score
    risk_score = 0
    risk_factors = []
    
    # 1. Disease-based risk
    high_risk_diseases = ["COVID-19", "Dengue", "Malaria", "Typhoid", "Pneumonia",
                         "Fracture", "Head Injury", "Deep Cut"]
    medium_risk_diseases = ["Influenza", "Viral Fever", "Bronchitis", "Gastroenteritis",
                           "Burn Injury", "Cut/Wound", "Stomach Ache"]
    
    if disease in high_risk_diseases:
        risk_score += 40
        risk_factors.append(f"Disease '{disease}' is considered high risk")
    elif disease in medium_risk_diseases:
        risk_score += 25
        risk_factors.append(f"Disease '{disease}' is considered medium risk")
    
    # 2. Symptom count risk
    if len(symptoms) >= 5:
        risk_score += 25
        risk_factors.append(f"Multiple symptoms ({len(symptoms)}) detected")
    elif len(symptoms) >= 3:
        risk_score += 15
        risk_factors.append(f"Several symptoms ({len(symptoms)}) detected")
    
    # 3. Duration indicators
    duration_patterns = {
        "days": 10,
        "weeks": 20,
        "months": 30,
        "long time": 25,
        "persistent": 20,
        "chronic": 25,
        "acute": 5
    }
    
    for pattern, score in duration_patterns.items():
        if pattern in user_message.lower():
            risk_score += score
            risk_factors.append(f"Duration indicator: '{pattern}' suggests ongoing condition")
            break
    
    # 4. Severity indicators
    severity_keywords = {
        "severe": 15,
        "acute": 10,
        "constant": 10,
        "unbearable": 20,
        "extreme": 20,
        "intense": 15
    }
    
    for keyword, score in severity_keywords.items():
        if keyword in user_message.lower():
            risk_score += score
            risk_factors.append(f"Severity indicator: '{keyword}'")
    
    # 5. Age indicators
    if "child" in user_message.lower() or "kid" in user_message.lower():
        risk_score += 5
        risk_factors.append("Young patient (child)")
    elif "elderly" in user_message.lower() or "old" in user_message.lower():
        risk_score += 10
        risk_factors.append("Elderly patient")
    
    # 6. Pre-existing conditions
    conditions = {
        "diabetes": 15, 
        "heart": 20, 
        "hypertension": 10,
        "asthma": 15, 
        "kidney": 15, 
        "cancer": 25,
        "smoking": 15, 
        "alcohol": 10, 
        "obese": 10
    }
    
    for condition, score in conditions.items():
        if condition in user_message.lower():
            risk_score += score
            risk_factors.append(f"Pre-existing condition: '{condition}'")
    
    # 7. Emergency keywords
    emergency_keywords = ["emergency", "severe", "unbearable", "can't breathe", "not breathing"]
    for keyword in emergency_keywords:
        if keyword in user_message.lower():
            risk_score += 20
            risk_factors.append(f"Emergency indicator: '{keyword}'")
            break
    
    # Determine risk level
    risk_level = "Low"
    if risk_score >= 60:
        risk_level = "High"
    elif risk_score >= 30:
        risk_level = "Medium"
    
    # Generate recommendations
    recommendations = []
    if risk_level == "High":
        recommendations = [
            "🚨 IMMEDIATE medical consultation is strongly advised",
            "🚨 Avoid self-medication",
            "🚨 Monitor symptoms closely",
            "🚨 Seek emergency care if symptoms worsen",
            "🚨 Call 108 if emergency"
        ]
    elif risk_level == "Medium":
        recommendations = [
            "⚠️ Consult a healthcare professional within 24-48 hours",
            "⚠️ Rest and stay hydrated",
            "⚠️ Track your symptoms",
            "⚠️ Avoid strenuous activities",
            "⚠️ Call 108 if condition worsens"
        ]
    else:
        recommendations = [
            "✅ Continue monitoring your symptoms",
            "✅ Stay hydrated and get rest",
            "✅ Consult a doctor if symptoms persist",
            "✅ Maintain a healthy lifestyle"
        ]
    
    return {
        "risk": risk_level,
        "risk_score": min(risk_score, 100),  # Cap at 100
        "risk_factors": risk_factors,
        "recommendations": recommendations,
        "symptom_count": len(symptoms),
        "disease_risk": disease in high_risk_diseases or disease in medium_risk_diseases
    }