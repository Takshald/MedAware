# response_generator.py
import random

# Comprehensive health recommendations
ADVICE = {
    "Common Cold": {
        "advice": [
            "Drink warm fluids like herbal tea or soup",
            "Get plenty of rest and sleep",
            "Use a humidifier to ease congestion",
            "Gargle with salt water for sore throat",
            "Take over-the-counter cold medication as needed",
            "Eat vitamin C rich foods like citrus fruits"
        ],
        "remedies": [
            "Honey and lemon tea for soothing sore throat",
            "Steam inhalation for congestion relief"
        ]
    },
    
    "Viral Fever": {
        "advice": [
            "Drink plenty of water and ORS solution",
            "Take adequate rest and avoid exertion",
            "Monitor your temperature every 4 hours",
            "Use a cold compress for fever management",
            "Take prescribed fever medication",
            "Eat light, easily digestible foods"
        ],
        "remedies": [
            "Tulsi (basil) tea for immune support",
            "Sponging with lukewarm water to reduce fever"
        ]
    },
    
    "Influenza": {
        "advice": [
            "Drink more fluids than usual",
            "Rest at home - stay home from work/school",
            "Take over-the-counter flu medication",
            "Use a humidifier for breathing comfort",
            "Monitor for complications",
            "Consult a doctor if fever persists beyond 3 days"
        ],
        "remedies": [
            "Ginger turmeric tea for inflammation",
            "Honey for cough relief"
        ]
    },
    
    "COVID-19": {
        "advice": [
            "Isolate yourself immediately",
            "Wear a face mask around others",
            "Seek medical advice immediately",
            "Monitor oxygen levels",
            "Stay hydrated and rest",
            "Inform your contacts about possible exposure",
            "Follow local health guidelines"
        ],
        "remedies": [
            "Vitamin C and D supplements (consult doctor)",
            "Zinc supplements (consult doctor)"
        ]
    },
    
    "Food Poisoning": {
        "advice": [
            "Drink ORS solution to prevent dehydration",
            "Avoid oily, spicy, and heavy foods",
            "Stay hydrated with clear fluids",
            "Eat bland foods like toast, rice, bananas",
            "Don't take anti-diarrheal medication without doctor's advice",
            "Seek medical help if symptoms are severe"
        ],
        "remedies": [
            "Ginger tea for nausea",
            "Plain yogurt for gut health"
        ]
    },
    
    "Migraine": {
        "advice": [
            "Rest in a dark, quiet room",
            "Apply cold or warm compresses to head",
            "Avoid bright lights and loud noises",
            "Stay hydrated",
            "Avoid known triggers",
            "Consider stress reduction techniques"
        ],
        "remedies": [
            "Peppermint oil for headache relief",
            "Caffeine (in small amounts) may help"
        ]
    },
    
    "Dengue": {
        "advice": [
            "Seek immediate medical attention",
            "Monitor platelet count regularly",
            "Stay hydrated - drink plenty of fluids",
            "Get adequate rest",
            "Take prescribed medication",
            "Keep mosquito nets to prevent further spread"
        ],
        "remedies": [
            "Papaya leaf juice for platelet count (consult doctor)",
            "Eat nutrient-rich foods for recovery"
        ]
    },
    
    "Malaria": {
        "advice": [
            "Immediate medical consultation is critical",
            "Take anti-malarial medication as prescribed",
            "Rest and stay comfortable",
            "Monitor fever patterns",
            "Prevent mosquito bites - use nets and repellents"
        ],
        "remedies": [
            "Stay in cool environment for fever management",
            "Eat light, nutritious meals"
        ]
    },
    
    "Typhoid": {
        "advice": [
            "Seek immediate medical attention",
            "Antibiotics are essential - complete full course",
            "High-calorie liquid diet",
            "Monitor temperature regularly",
            "Get adequate rest",
            "Maintain good hygiene"
        ],
        "remedies": [
            "Liquid diet: soups, broths, porridge",
            "Oral rehydration for hydration"
        ]
    },
    
    "Pneumonia": {
        "advice": [
            "URGENT: Seek immediate medical care",
            "Take antibiotics as prescribed - complete full course",
            "Get plenty of rest",
            "Stay hydrated",
            "Use a cool mist humidifier",
            "Monitor breathing difficulty",
            "Deep breathing exercises"
        ],
        "remedies": [
            "Warm fluids for symptom relief",
            "Follow doctor's instructions strictly"
        ]
    },
    
    "Minor Fall Injury": {
        "advice": [
            "Apply ice pack to reduce swelling (15-20 minutes every few hours)",
            "Rest the injured area and avoid putting weight on it",
            "Keep the injured area elevated if possible",
            "Take over-the-counter pain relievers if needed",
            "Monitor for worsening pain or swelling",
            "Use compression bandage for support"
        ],
        "remedies": [
            "Ice therapy for first 48 hours",
            "Heat therapy after 48 hours for muscle relaxation",
            "Arnica gel for bruising"
        ]
    },
    
    "Burn Injury": {
        "advice": [
            "Run cool (not cold) water over the burn for 10-15 minutes",
            "Do NOT apply ice directly to the burn",
            "Cover with a sterile, non-stick bandage",
            "Take over-the-counter pain relievers if needed",
            "Watch for signs of infection (redness, swelling, pus)",
            "For large burns or burns on face/hands, seek medical attention immediately"
        ],
        "remedies": [
            "Aloe vera gel for soothing minor burns",
            "Honey dressing for antibacterial properties",
            "Apply light moisturizer once cooled"
        ]
    },
    
    "Cut/Wound": {
        "advice": [
            "Clean the wound with clean running water",
            "Apply gentle pressure with a clean cloth to stop bleeding",
            "Apply antibiotic ointment to prevent infection",
            "Cover with a sterile bandage",
            "Keep the wound clean and dry",
            "Watch for signs of infection"
        ],
        "remedies": [
            "Keep wound elevated above heart to reduce bleeding",
            "Turmeric paste for natural antiseptic",
            "Change dressing daily"
        ]
    },
    
    "Stomach Ache": {
        "advice": [
            "Rest and avoid eating for a few hours",
            "Drink clear fluids like water or broth",
            "Avoid spicy, oily, or heavy foods",
            "Eat small, bland meals like toast or crackers",
            "Avoid caffeine and alcohol",
            "Consult a doctor if pain persists or worsens"
        ],
        "remedies": [
            "Ginger tea for nausea",
            "Peppermint tea for gas relief",
            "BRAT diet: Bananas, Rice, Applesauce, Toast"
        ]
    },
    
    "Fracture": {
        "advice": [
            "URGENT: Seek immediate medical attention",
            "Do NOT move the injured area",
            "Immobilize the area with a splint if possible",
            "Apply ice pack to reduce swelling (not directly on skin)",
            "Take pain medication if available",
            "Call emergency services if severe"
        ],
        "remedies": [
            "Follow doctor's instructions for care",
            "Maintain a balanced diet with calcium and vitamin D",
            "Physical therapy after healing"
        ]
    },
    
    "Head Injury": {
        "advice": [
            "URGENT: Seek immediate medical attention",
            "Do NOT move the person if serious injury is suspected",
            "Apply ice pack to reduce swelling",
            "Monitor for signs of concussion: confusion, vomiting, dizziness",
            "Keep the person awake and alert",
            "Do NOT give pain medication without doctor's advice"
        ],
        "remedies": [
            "Rest in a quiet, dark room",
            "Avoid screens and loud noises",
            "Monitor symptoms closely"
        ]
    },
    
    "Muscle Strain": {
        "advice": [
            "Rest the injured muscle",
            "Apply ice pack for 15-20 minutes every few hours",
            "Compress with elastic bandage",
            "Elevate the injured area if possible",
            "Take over-the-counter pain relievers",
            "Gentle stretching when pain subsides"
        ],
        "remedies": [
            "Heat therapy after 48 hours",
            "Gentle massage with essential oils",
            "Turmeric milk for anti-inflammatory benefits"
        ]
    },
    
    "Deep Cut": {
        "advice": [
            "URGENT: Seek immediate medical attention",
            "Apply firm pressure to control bleeding",
            "Do NOT remove any embedded objects",
            "Keep the wound elevated above the heart",
            "Seek emergency medical care for stitches",
            "Do NOT apply any ointments before doctor's evaluation"
        ],
        "remedies": [
            "Follow doctor's care instructions",
            "Keep wound clean and dry",
            "Complete prescribed antibiotics course"
        ]
    },
    
    "Bronchitis": {
        "advice": [
            "Get plenty of rest",
            "Drink fluids to stay hydrated",
            "Use a humidifier or steam inhalation",
            "Avoid smoke and irritants",
            "Take prescribed medication",
            "Consult a doctor if symptoms worsen"
        ],
        "remedies": [
            "Ginger tea with honey for throat relief",
            "Salt water gargle"
        ]
    },
    
    "Gastroenteritis": {
        "advice": [
            "Drink ORS to stay hydrated",
            "Avoid solid foods initially",
            "Eat small, frequent meals",
            "Avoid dairy and fatty foods",
            "Rest and recover",
            "Seek medical help if dehydration is severe"
        ],
        "remedies": [
            "Clear broth or soup",
            "Coconut water for electrolytes"
        ]
    }
}

# Default advice for unknown diseases
DEFAULT_ADVICE = {
    "advice": [
        "Consult a healthcare professional for proper diagnosis",
        "Monitor your symptoms and note any changes",
        "Stay hydrated and get adequate rest",
        "Keep track of your symptoms for the doctor"
    ],
    "remedies": [
        "Write down all symptoms to share with doctor",
        "Don't self-medicate without professional advice"
    ]
}

def generate_response(disease, risk, emergency, symptoms=None, user_message=None):
    """
    Generate personalized health response
    
    Args:
        disease: Predicted disease
        risk: Risk assessment dict
        emergency: Emergency detection dict
        symptoms: List of symptoms
        user_message: Original user message
    
    Returns:
        dict: Generated response with advice and recommendations
    """
    
    response = {}
    response["disease"] = disease
    
    # Handle risk extraction safely
    if isinstance(risk, dict):
        response["risk"] = risk.get("risk", "Low")
        risk_level = response["risk"]
    else:
        response["risk"] = str(risk)
        risk_level = str(risk)
    
    # Get disease-specific advice
    if disease in ADVICE:
        advice_data = ADVICE[disease]
        response["advice"] = advice_data.get("advice", DEFAULT_ADVICE["advice"])
        response["remedies"] = advice_data.get("remedies", [])
    else:
        response["advice"] = DEFAULT_ADVICE["advice"]
        response["remedies"] = []
    
    # HIGH RISK - Show full emergency warning
    if risk_level == "High":
        response["priority"] = "CRITICAL"
        response["message"] = (
            "# 🚨 EMERGENCY WARNING 🚨\n\n"
            "⚠️ **IMMEDIATE MEDICAL EMERGENCY DETECTED!**\n"
            "⚠️ **CRITICAL - IMMEDIATE ACTION REQUIRED:**\n"
            "⚠️ **CALL EMERGENCY SERVICES NOW:**\n"
            "⚠️ **108** - Ambulance & Emergency Services\n"
            "⚠️ **112** - All-in-One Emergency Number\n"
            "⚠️ **NEARBY HOSPITALS WITH EMERGENCY SERVICES:**\n\n"
            "⚠️ **AIIMS**\n"
            "⚠️ **Type:** Government Hospital\n"
            "⚠️ **Services:** 24/7 Emergency, ICU, Trauma Center\n"
            "⚠️ **Contact:** 011-26588500\n\n"
            "⚠️ **Apollo Hospitals**\n"
            "⚠️ **Type:** Private Hospital\n"
            "⚠️ **Services:** 24/7 Emergency, Cardiology, Neurology\n"
            "⚠️ **Contact:** 1860-500-7788\n\n"
            "⚠️ **Fortis Hospital**\n"
            "⚠️ **Type:** Private Hospital\n"
            "⚠️ **Services:** 24/7 Emergency, Surgery, ICU\n"
            "⚠️ **Contact:** 1800-102-0202\n\n"
            "⚠️ **Government Medical College Hospital**\n"
            "⚠️ **Type:** Government Hospital\n"
            "⚠️ **Services:** 24/7 Emergency, All Departments\n"
            "⚠️ **Contact:** Local Directory\n\n"
            "⚠️ **Community Health Center**\n"
            "⚠️ **Type:** Government Hospital\n"
            "⚠️ **Services:** 24/7 Emergency, Primary Care\n"
            "⚠️ **Contact:** Local Directory\n\n"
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
    elif risk_level == "Medium":
        response["priority"] = "URGENT"
        response["message"] = (
            "# ⚠️ URGENT WARNING ⚠️\n\n"
            "⚠️ **URGENT MEDICAL ATTENTION NEEDED**\n"
            f"⚠️ **Detected Condition:** {disease}\n"
            "⚠️ **Recommended Actions:**\n"
            "1. 🏥 **Visit the nearest hospital emergency room**\n"
            "2. 📞 **Call your doctor immediately**\n"
            "3. 📋 **Monitor your condition closely**\n"
            "4. 🚑 **Call 108 if symptoms worsen**\n\n"
            "⚠️ **Emergency Contact:**\n"
            "• 📱 **108** - Ambulance Service\n"
            "• 📱 **112** - All Emergencies\n"
            "• 🏥 **Visit nearest hospital**\n\n"
            "⚠️ **Your health matters - please take action!**"
        )
    else:
        # Low Risk - Normal health advice
        if disease == "Unknown":
            response["message"] = (
                "🤔 I've analyzed your symptoms, but I need more information.\n\n"
                "To help you better, please tell me:\n"
                "• How long have you had these symptoms?\n"
                "• Are there any additional symptoms?\n"
                "• How severe are they?\n\n"
                "Also, consider seeing a doctor for a proper diagnosis."
            )
        else:
            # Check if it's an injury
            injury_keywords = ["injury", "fall", "burn", "cut", "wound", "sprain", "strain"]
            if any(keyword in disease.lower() for keyword in injury_keywords):
                response["message"] = (
                    f"🩹 **Injury Analysis**\n\n"
                    f"Based on your description, you may have **{disease}**.\n\n"
                    "💡 **Recommended Actions:**\n"
                    "1. 🧊 **Apply ice or cold compress** (if fresh injury)\n"
                    "2. 🩹 **Clean and protect the affected area**\n"
                    "3. 📋 **Monitor for signs of infection**\n"
                    "4. 👨‍⚕️ **See a doctor if it doesn't improve**\n\n"
                    "Take care and monitor your symptoms! 😊"
                )
            elif "stomach" in disease.lower() or "ache" in disease.lower():
                response["message"] = (
                    f"🩺 **Stomach Discomfort Analysis**\n\n"
                    f"Based on your symptoms, you may have **{disease}**.\n\n"
                    "💡 **Recommended Actions:**\n"
                    "1. 🍵 **Drink warm fluids like herbal tea**\n"
                    "2. 🍚 **Eat small, bland meals**\n"
                    "3. 🚫 **Avoid spicy, oily, or heavy foods**\n"
                    "4. 👨‍⚕️ **Consult a doctor if pain persists**\n\n"
                    "Feel better soon! 😊"
                )
            else:
                response["message"] = (
                    f"🩺 **Health Analysis**\n\n"
                    f"Based on your symptoms, you may have **{disease}**.\n\n"
                    "💡 **Recommended Actions:**\n"
                    "1. 😴 **Rest and take care of yourself**\n"
                    "2. 📋 **Monitor your symptoms for 24-48 hours**\n"
                    "3. 💧 **Stay hydrated**\n"
                    "4. 👨‍⚕️ **See a doctor if things don't improve**\n\n"
                    "Feel better soon! 😊"
                )
    
    # Add advice section for non-emergency cases
    if risk_level != "High":
        response["advice_section"] = {
            "title": "💊 Self-Care Advice",
            "items": response["advice"]
        }
        
        if response.get("remedies"):
            response["remedy_section"] = {
                "title": "🌿 Home Remedies",
                "items": response["remedies"]
            }
    
    # Add general recommendations
    if isinstance(risk, dict):
        if risk.get("recommendations") and risk_level != "High":
            response["general_recommendations"] = risk["recommendations"]
    
    return response