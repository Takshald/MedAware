# general_chat.py
import random

def general_chat(message):
    """Enhanced general chat with contextual responses"""
    
    message = message.lower().strip()
    
    # Extended greeting patterns
    greetings = [
        "hi", "hello", "hey", "hii", "hiii",
        "good morning", "good afternoon", "good evening",
        "good night", "yo", "hola", "namaste",
        "howdy", "greetings", "sup", "what's up", "how are you",
        "how do you do", "nice to meet you", "hey there",
        "good day", "salutations", "aloha"
    ]
    
    # Extended thanks patterns
    thanks = [
        "thanks", "thank you", "thankyou",
        "thx", "thanks a lot", "appreciate",
        "much appreciated", "thank you very much", "thanks so much",
        "i appreciate it", "thanks a ton", "appreciate it",
        "you're awesome", "amazing"
    ]
    
    # Help words
    help_words = [
        "help", "who are you", "what can you do", 
        "how can you help", "about you", "about medaware",
        "tell me about yourself", "what is your purpose",
        "what do you do", "capabilities", "features",
        "how does this work", "guide me"
    ]
    
    # Health tips
    health_tips = [
        "health tips", "tips", "healthy", "stay healthy",
        "health advice", "suggestion", "recommendation",
        "wellness tips", "healthy living", "how to stay healthy",
        "health hacks", "wellness advice", "life hacks health"
    ]
    
    # Water
    water = [
        "water", "how much water", "drink water", 
        "hydration", "water intake", "daily water",
        "water consumption", "stay hydrated", "dehydrated"
    ]
    
    # Diet
    diet = [
        "diet", "healthy food", "nutrition", "food",
        "what should i eat", "eating habits", "balanced diet",
        "diet plan", "meal plan", "healthy eating", "nutrition tips",
        "meal planning", "food advice", "nutrients"
    ]
    
    # Exercise
    exercise = [
        "exercise", "workout", "fitness", "gym",
        "physical activity", "workout routine", "exercise tips",
        "stay fit", "workout plan", "training", "yoga",
        "pilates", "running", "walking"
    ]
    
    # Sleep
    sleep = [
        "sleep", "insomnia", "sleep tips", "sleeping",
        "good sleep", "sleeping problems", "sleep disorders",
        "rest", "better sleep", "sleep schedule",
        "can't sleep", "nightmares", "tired"
    ]
    
    # Emergency
    emergency = [
        "emergency", "ambulance", "108", "critical",
        "urgent", "emergency services", "help emergency",
        "medical emergency", "crisis", "danger"
    ]
    
    # Hospital
    hospital = [
        "hospital", "doctor", "appointment", "nearby hospital",
        "clinic", "medical center", "healthcare facility",
        "physician", "specialist", "consult doctor",
        "find doctor", "medical help"
    ]
    
    # Goodbye
    goodbye = [
        "bye", "goodbye", "see you", "take care",
        "see you later", "farewell", "catch you later",
        "have a good day", "until next time", "adios",
        "see ya", "later", "peace out"
    ]
    
    # ---------------- Contextual Understanding ----------------
    
    # Mood/Emotion responses
    if any(word in message for word in ["sad", "depressed", "lonely", "worried", "anxious"]):
        return {
            "general": True,
            "response": random.choice([
                "💙 I hear you. It's okay to not be okay sometimes. I'm here for you. Would you like to talk about what's bothering you? Or I can share some mental wellness tips.",
                
                "😔 I'm sorry you're feeling this way. You're not alone in this. Remember, reaching out is a sign of strength, not weakness. How can I support you today?",
                
                "Your feelings are valid. 💕 If you need someone to talk to, I'm here. We can discuss stress relief, or you can just vent. Whatever you need."
            ])
        }
    
    # Personal connection
    if any(word in message for word in ["how are you", "how's it going", "what's up", "how's your day"]):
        return {
            "general": True,
            "response": random.choice([
                "Aww, thanks for asking! 😊 I'm fantastic - I get to help people like you every day! How are YOU doing?",
                
                "I'm doing great! 🌟 Just sitting here in the cloud, waiting to help you. What's on your mind today?",
                
                "I'm wonderful, thanks for checking in! 💙 You know what would make my day better? Helping you with your health concerns!"
            ])
        }
    
    # Jokes/fun
    if any(word in message for word in ["joke", "funny", "laugh", "humor", "make me smile"]):
        jokes = [
            "Why did the patient bring a ladder to the hospital?\nBecause they heard the doctor had a 'high' patient! 😄",
            
            "What did the cough say to the doctor?\n'Help me, I'm cough-ing!' 🤣",
            
            "Why don't germs like hand sanitizer?\nBecause it's their worst 'enemy'! 🦠",
            
            "What did the fever say to the thermometer?\n'You're taking my temperature, but I'm already HOT!' 😂"
        ]
        return {
            "general": True,
            "response": random.choice(jokes)
        }
    
    # ---------------- Greeting ----------------
    if any(word == message for word in greetings) or any(word in message for word in greetings):
        return {
            "general": True,
            "response": random.choice([
                "👋 Hello! Welcome to MedAware AI.\n\nI'm your AI-powered healthcare assistant.\n\nI can help you with:\n✅ Disease prediction\n✅ Symptom analysis\n✅ Injury detection (falls, burns, cuts)\n✅ Risk assessment\n✅ Emergency detection\n✅ Health tips\n✅ Hospital & doctor guidance\n\nHow can I assist you today?",
                
                "Hey there! 🌟 I'm MedAware AI, your health buddy!\n\nI'm here to help you with anything health-related. Just tell me what's bothering you, and I'll do my best to help.\n\nWhat brings you here today?",
                
                "Hi! 👋 Great to see you! I'm MedAware, your friendly health AI.\n\nI can analyze symptoms, predict diseases, detect emergencies, and give health advice. Just describe how you're feeling!\n\nReady when you are! 😊"
            ])
        }
    
    # ---------------- Thanks ----------------
    if any(word in message for word in thanks):
        return {
            "general": True,
            "response": random.choice([
                "😊 You're welcome! Stay healthy and take care. If you have any health concerns, I'm always here to help.",
                
                "Aww, thank you! 💙 It means a lot to me! Remember, your health matters. Don't hesitate to come back if you need anything!",
                
                "My pleasure! 🌟 I'm glad I could help. Your well-being is important to me. Take care and stay safe!"
            ])
        }
    
    # ---------------- About ----------------
    if any(word in message for word in help_words):
        return {
            "general": True,
            "response": random.choice([
                "🤖 I am MedAware AI - your health assistant!\n\nI analyze symptoms using AI and NLP to:\n• Predict possible diseases\n• Detect injuries (falls, burns, cuts, fractures)\n• Assess health risk\n• Detect emergencies\n• Suggest basic health advice\n• Recommend medical consultation when necessary.\n\nHow can I help you today?",
                
                "I'm MedAware! 🌟 Think of me as your personal health guide. I use advanced AI to understand your health concerns and provide helpful insights.\n\nSome cool things I can do:\n🔍 Symptom analysis\n💊 Disease prediction\n🩹 Injury detection\n📊 Risk assessment\n🚨 Emergency detection\n💡 Health tips\n\nWhat would you like to know?"
            ])
        }
    
    # ---------------- Health Tips ----------------
    if any(word in message for word in health_tips):
        return {
            "general": True,
            "response": random.choice([
                "💚 Healthy Lifestyle Tips:\n\n🥗 Eat a balanced diet\n💧 Drink 2–3 litres of water daily\n🏃 Exercise at least 30 minutes daily\n😴 Sleep 7–8 hours\n🚭 Avoid smoking\n🍺 Limit alcohol\n🩺 Get regular health check-ups\n\nYour health is your wealth!",
                
                "🌟 Quick Wellness Tips:\n\n• Start your day with lemon water\n• Take breaks from screens\n• Practice deep breathing\n• Eat colorful fruits and veggies\n• Stay active throughout the day\n• Connect with loved ones\n\nSmall changes, big results! 💪"
            ])
        }
    
    # ---------------- Water ----------------
    if any(word in message for word in water):
        return {
            "general": True,
            "response": random.choice([
                "💧 Most adults should drink around 2–3 litres of water daily. Increase your intake during hot weather or after exercise.",
                
                "Hydration tip! 💦 Your body needs water to function properly. Try to sip water throughout the day rather than drinking a lot at once. And remember, thirst is a sign you're already dehydrated!",
                
                "Water is life! 💧 Aim for 8 glasses a day. If you're active or in hot weather, drink even more. Your skin, organs, and brain will thank you! 🧠✨"
            ])
        }
    
    # ---------------- Diet ----------------
    if any(word in message for word in diet):
        return {
            "general": True,
            "response": random.choice([
                "🥗 A healthy diet includes:\n\n• Fruits and vegetables (5 servings/day)\n• Whole grains\n• Lean protein\n• Low-fat dairy\n• Nuts and seeds\n\nAvoid excessive sugar, salt, and processed foods.\n\nEat the rainbow! 🌈",
                
                "Nutrition matters! 🌿 Focus on whole, unprocessed foods. Fill half your plate with veggies, a quarter with protein, and a quarter with complex carbs. And don't forget healthy fats!",
                
                "Healthy eating doesn't have to be boring! 🍎 Try incorporating:\n• Colorful veggies\n• Lean proteins\n• Healthy fats like avocado\n• Whole grains\n• Plenty of herbs and spices\n\nYour body will thank you! 💚"
            ])
        }
    
    # ---------------- Exercise ----------------
    if any(word in message for word in exercise):
        return {
            "general": True,
            "response": random.choice([
                "🏃 Adults should perform at least 150 minutes of moderate exercise every week along with muscle-strengthening activities.\n\nSome ideas:\n🚶 Walking (30 min daily)\n🧘 Yoga\n💪 Strength training\n🏊 Swimming\n🚴 Cycling\n\nFind what you love and stick with it!",
                
                "Movement is medicine! 🏋️ Regular exercise:\n• Boosts mood\n• Improves sleep\n• Strengthens heart\n• Builds muscle\n• Reduces stress\n\nStart small and build up. Your future self will thank you! 💪"
            ])
        }
    
    # ---------------- Sleep ----------------
    if any(word in message for word in sleep):
        return {
            "general": True,
            "response": random.choice([
                "😴 Adults should sleep 7–9 hours every night.\n\nSleep tips:\n• Maintain a consistent sleep schedule\n• Avoid screens 1 hour before bed\n• Keep your room dark and cool\n• Avoid caffeine after 3 PM\n• Create a relaxing bedtime routine\n\nSleep is essential for health! 🌙",
                
                "Sleep hygiene is crucial! 💤 Here are my top tips:\n\n• Go to bed at the same time every night\n• No phone in bed (it's tempting, I know!)\n• Make your bedroom a sanctuary\n• Read or meditate before sleep\n\nSweet dreams! ✨"
            ])
        }
    
    # ---------------- Emergency ----------------
    if any(word in message for word in emergency):
        return {
            "general": True,
            "response": "🚨 If you have severe chest pain, difficulty breathing, heavy bleeding, seizures, or loss of consciousness, call 108 immediately or visit the nearest emergency hospital.\n\n⚠️ **DO NOT WAIT** - When in doubt, seek emergency care immediately!"
        }
    
    # ---------------- Hospital ----------------
    if any(word in message for word in hospital):
        return {
            "general": True,
            "response": "🏥 MedAware can help you locate nearby hospitals and book appointments with available doctors.\n\nWould you like me to:\n• Find hospitals near you?\n• Book a consultation?\n• Suggest specialists?\n\nJust let me know what you need!"
        }
    
    # ---------------- Goodbye ----------------
    if any(word == message for word in goodbye) or any(word in message for word in goodbye):
        return {
            "general": True,
            "response": random.choice([
                "👋 Thank you for using MedAware AI. Stay healthy and have a wonderful day!",
                
                "Take care and stay safe! 🌟 Remember, I'm always here if you need anything health-related. Goodbye!",
                
                "Until next time! 💙 Your health matters to me. Keep smiling and stay healthy!"
            ])
        }
    
    # ---------------- Unknown ----------------
    return {
        "general": False
    }