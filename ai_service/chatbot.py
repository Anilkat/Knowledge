import re
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

# Define intent categories and sample queries in English and Nepali
INTENTS = {
    'greeting': [
        'hello', 'hi', 'hey', 'good morning', 'good afternoon', 'namaste', 'namaskar',
        'नमस्ते', 'नमस्कार', 'सञ्चै हुनुहुन्छ', 'के छ'
    ],
    'book_location': [
        'where is the book', 'where to find the book', 'location of book', 'shelf location of',
        'कहाँ छ', 'किताब कहाँ राखिएको छ', 'लोकेसन कहाँ हो', 'कुन र्याकमा छ', 'खोजिदेउ'
    ],
    'list_books': [
        'show available books', 'list of books', 'available books', 'show books',
        'किताब देखाउनुहोस्', 'किताबहरु के के छन्', 'उपलब्ध पुस्तकहरु', 'किताबको सूची'
    ],
    'recommend_papers': [
        'recommend research papers on', 'suggest papers on', 'research papers for', 'papers related to',
        'अनुसन्धान पत्र', 'रिसर्च पेपर सिफारिस', 'रिसर्च पेपर देखाउनुहोस्'
    ],
    'due_books': [
        'what books are due', 'due books this week', 'overdue books', 'my borrowed books',
        'तिर्नुपर्ने किताब', 'किताब कहिले बुझाउने', 'बुझाउन बाँकी किताबहरु', 'मेरो सापटी किताब'
    ],
    'fine_inquiry': [
        'how much fine do i owe', 'my fine amount', 'outstanding fine', 'pending fines',
        'जरिवाना कति छ', 'मेरो जरिवाना', 'फाइन कति तिर्नुपर्छ'
    ],
    'latest_papers': [
        'latest papers in', 'new publications in', 'latest research articles',
        'भर्खरैका अनुसन्धान', 'नयाँ रिसर्च पेपरहरु', 'भर्खरै प्रकाशित रिसर्च'
    ],
    'my_profile': [
        'who am i', 'my profile', 'my account', 'my details', 'tell me about myself',
        'show my information', 'my membership', 'my member id', 'my student id',
        'what is my name', 'my library card', 'my registration', 'about me',
        'my info', 'show my profile', 'view my account', 'my library account',
        'मेरो प्रोफाइल', 'मेरो विवरण', 'मेरो जानकारी', 'मेरो सदस्यता',
        'मेरो नाम के हो', 'मेरो विद्यार्थी आईडी', 'मलाई को भनिन्छ'
    ]
}

# Flat list of queries and their mapped intents
corpus = []
intent_labels = []
for intent, queries in INTENTS.items():
    for q in queries:
        corpus.append(q.lower())
        intent_labels.append(intent)

# Fit TF-IDF Vectorizer
vectorizer = TfidfVectorizer()
tfidf_matrix = vectorizer.fit_transform(corpus)

def detect_intent(query_text):
    """
    Classifies intent of query using TF-IDF cosine similarity.
    Returns (intent, confidence)
    """
    q_vec = vectorizer.transform([query_text.lower()])
    sim = cosine_similarity(q_vec, tfidf_matrix).flatten()
    max_idx = sim.argmax()
    confidence = float(sim[max_idx])
    
    # Keyword-based fallbacks for better accuracy
    q = query_text.lower()
    
    # Check user profile / account info
    if any(k in q for k in ['my profile', 'my account', 'my details', 'my info', 'who am i',
                             'my membership', 'my member id', 'my student id', 'about me',
                             'my library card', 'मेरो प्रोफाइल', 'मेरो विवरण', 'मेरो जानकारी',
                             'मेरो सदस्यता', 'मेरो नाम', 'मेरो विद्यार्थी']):
        return 'my_profile', 1.0
    
    # Check fine
    if any(k in q for k in ['fine', 'owe', 'money', 'charge', 'जरिवाना', 'फाइन']):
        return 'fine_inquiry', 1.0
        
    # Check due books
    if any(k in q for k in ['due', 'overdue', 'return date', 'date due', 'तिर्नुपर्ने', 'बुझाउन']):
        return 'due_books', 1.0
        
    # Check location
    if any(k in q for k in ['where is', 'shelf', 'rack', 'location', 'कहाँ', 'र्याक', 'लोकेसन']):
        return 'book_location', 1.0
        
    # Check research recommendations
    if any(k in q for k in ['research paper', 'thesis', 'dissertation', 'paper', 'doi', 'अनुसन्धान पत्र', 'रिसर्च पेपर']):
        return 'recommend_papers', 1.0
        
    # Check book listing
    if any(k in q for k in ['show', 'list', 'available', 'book', 'किताब', 'पुस्तक']):
        return 'list_books', 0.9

    if confidence < 0.2:
        return 'unknown', 0.0
        
    return intent_labels[max_idx], confidence

def extract_entities(query_text):
    """
    Extracts key subjects/keywords (entities) from queries.
    For example: "Where is the Data Structures book?" -> Entity: "Data Structures"
    """
    q = query_text.lower()
    
    # Stop words and prompt fillers to clean up
    fillers = [
        'where is the', 'where is', 'show available', 'show', 'list of', 'recommend research papers on',
        'suggest papers on', 'research papers for', 'papers related to', 'latest papers in',
        'book on', 'books on', 'paper on', 'papers on', 'book named', 'book', 'paper',
        'कहाँ छ', 'किताब कहाँ राखिएको छ', 'किताब देखाउनुहोस्', 'उपलब्ध', 'को किताब', 'को रिसर्च पेपर',
        'सम्बन्धी', 'को बारेमा', 'भन्दिनु न', 'कागजात', 'भर्खरैका', 'नयाँ', 'चाहियो'
    ]
    
    entity = query_text
    for filler in fillers:
        entity = re.sub(r'\b' + re.escape(filler) + r'\b', '', entity, flags=re.IGNORECASE)
        
    # Strip question marks and trim whitespace
    entity = entity.replace('?', '').replace('!', '').strip()
    
    # If entity is empty, return None
    if len(entity) < 2:
        return None
        
    return entity

def generate_chatbot_response(query, user_id=None, db_context=None):
    """
    Combines intent detection, entity parsing, and database context to yield a natural response.
    """
    intent, confidence = detect_intent(query)
    entity = extract_entities(query)
    
    # Detect language
    is_nepali = any(ord(char) > 127 for char in query)
    
    response = ""
    action = None
    
    if intent == 'greeting':
        if is_nepali:
            response = "नमस्ते! म स्मार्ट पुस्तकालय सहायक हुँ। म तपाईंलाई किताब खोज्न, जरिवाना विवरण हेर्न, वा रिसर्च पेपर सिफारिस गर्न मद्दत गर्न सक्छु। म तपाईंलाई कसरी मद्दत गरूँ?"
        else:
            response = "Hello! I am your Smart Library Assistant. I can help you locate books, check fines, view due dates, or recommend research papers. How can I assist you today?"
            
    elif intent == 'book_location':
        action = 'search_location'
        if is_nepali:
            response = f"म '{entity}' किताबको स्थान खोज्दैछु..." if entity else "कृपया तपाईंले खोज्नुभएको किताबको नाम भन्नुहोस्।"
        else:
            response = f"Searching shelf location for '{entity}'..." if entity else "Please specify the book name you are looking for."
            
    elif intent == 'list_books':
        action = 'list_books'
        if is_nepali:
            response = f"म '{entity}' सम्बन्धित उपलब्ध किताबहरू खोज्दैछु..." if entity else "उपलब्ध किताबहरूको सूची खोज्दैछु..."
        else:
            response = f"Listing available books matching '{entity}'..." if entity else "Fetching all available books..."
            
    elif intent == 'recommend_papers':
        action = 'recommend_papers'
        if is_nepali:
            response = f"म '{entity}' सम्बन्धित अनुसन्धान पत्रहरू सिफारिस गर्दैछु..." if entity else "म तपाईंको लागि रिसर्च पेपरहरू सिफारिस गर्दैछु..."
        else:
            response = f"Finding top research papers on '{entity}'..." if entity else "Compiling personalized research recommendations..."
            
    elif intent == 'due_books':
        action = 'due_books'
        if is_nepali:
            response = "तपाईंको बुझाउन बाँकी किताबहरू र तिनीहरूको अन्तिम मिति जाँच गर्दैछु..."
        else:
            response = "Checking your currently borrowed books and their due dates..."
            
    elif intent == 'fine_inquiry':
        action = 'fine_inquiry'
        if is_nepali:
            response = "तपाईंको बाँकी जरिवाना विवरण जाँच गर्दैछु..."
        else:
            response = "Checking your outstanding fine details..."

    elif intent == 'my_profile':
        action = 'my_profile'
        if is_nepali:
            response = "तपाईंको पुस्तकालय खाताको विवरण ल्याउँदैछु..."
        else:
            response = "Fetching your library account and profile details..."
            
    elif intent == 'latest_papers':
        action = 'latest_papers'
        if is_nepali:
            response = f"म '{entity}' सम्बन्धी भर्खरै प्रकाशित रिसर्च पेपरहरू खोज्दैछु..." if entity else "भर्खरै थपिएका अनुसन्धान पत्रहरू खोज्दैछु..."
        else:
            response = f"Finding latest research papers on '{entity}'..." if entity else "Fetching the latest research publications..."
            
    else:
        if is_nepali:
            response = "माफ गर्नुहोस्, मैले तपाईंको प्रश्न बुझ्न सकिन। के तपाईं पुनः सोध्न सक्नुहुन्छ?"
        else:
            response = "I'm sorry, I didn't quite get that. Could you please rephrase your question?"
            
    return {
        'intent': intent,
        'confidence': confidence,
        'entity': entity,
        'response': response,
        'action': action,
        'language': 'ne' if is_nepali else 'en'
    }
