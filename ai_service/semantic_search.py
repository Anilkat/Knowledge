import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

# Try loading sentence_transformers and faiss. Fall back to TF-IDF cosine similarity if they aren't installed.
HAS_TRANSFORMERS = False
try:
    from sentence_transformers import SentenceTransformer
    import faiss
    HAS_TRANSFORMERS = True
except ImportError:
    pass

model = None
def get_embedding_model():
    global model, HAS_TRANSFORMERS
    if not HAS_TRANSFORMERS:
        return None
    if model is None:
        try:
            # Using a small, lightweight model
            model = SentenceTransformer('all-MiniLM-L6-v2')
        except Exception:
            HAS_TRANSFORMERS = False
    return model

def semantic_search_books(query, books_list, top_n=5):
    """
    Performs vector search over books list.
    """
    if not books_list:
        return []
        
    # Prepare text for search index
    texts = []
    for b in books_list:
        text = f"{b.get('title', '')} {b.get('subtitle', '') or ''} {b.get('author', '')} {b.get('subject', '')} {b.get('description', '')} {b.get('keywords', '')}"
        texts.append(text)
        
    model = get_embedding_model()
    if HAS_TRANSFORMERS and model is not None:
        try:
            # Embed documents
            doc_embeddings = model.encode(texts, show_progress_bar=False)
            doc_embeddings = np.array(doc_embeddings).astype('float32')
            
            # Embed query
            query_embedding = model.encode([query], show_progress_bar=False)
            query_embedding = np.array(query_embedding).astype('float32')
            
            # Vector indexing with FAISS
            dimension = doc_embeddings.shape[1]
            index = faiss.IndexFlatIP(dimension) # Cosine similarity (Inner Product on normalized vectors)
            
            # Normalize vectors
            faiss.normalize_L2(doc_embeddings)
            faiss.normalize_L2(query_embedding)
            
            index.add(doc_embeddings)
            scores, indices = index.search(query_embedding, top_n)
            
            results = []
            for rank, (score, idx) in enumerate(zip(scores[0], indices[0])):
                if idx < 0: continue
                book = books_list[idx]
                results.append({
                    'id': book['id'],
                    'title': book['title'],
                    'author': book['author'],
                    'subject': book['subject'],
                    'score': float(round(score * 100, 2)),
                    'search_mode': 'semantic (vector)'
                })
            return results
        except Exception:
            # If FAISS search fails, fall back to TF-IDF cosine similarity
            pass

    # Fallback: TF-IDF Cosine Similarity (Semantic query expansion via keywords)
    vectorizer = TfidfVectorizer(stop_words='english')
    tfidf_matrix = vectorizer.fit_transform(texts)
    query_vec = vectorizer.transform([query])
    
    sim = cosine_similarity(query_vec, tfidf_matrix).flatten()
    sorted_indices = sim.argsort()[::-1][:top_n]
    
    results = []
    for idx in sorted_indices:
        if sim[idx] == 0:
            continue
        book = books_list[idx]
        results.append({
            'id': book['id'],
            'title': book['title'],
            'author': book['author'],
            'subject': book['subject'],
            'score': float(round(sim[idx] * 100, 2)),
            'search_mode': 'semantic (TF-IDF fallback)'
        })
        
    return results


def semantic_search_papers(query, papers_list, top_n=5):
    """
    Performs semantic vector search over research papers.
    """
    if not papers_list:
        return []
        
    texts = []
    for p in papers_list:
        text = f"{p.get('title', '')} {p.get('authors', '')} {p.get('abstract', '')} {p.get('keywords', '')} {p.get('department', '')}"
        texts.append(text)
        
    model = get_embedding_model()
    if HAS_TRANSFORMERS and model is not None:
        try:
            doc_embeddings = model.encode(texts, show_progress_bar=False)
            doc_embeddings = np.array(doc_embeddings).astype('float32')
            
            query_embedding = model.encode([query], show_progress_bar=False)
            query_embedding = np.array(query_embedding).astype('float32')
            
            dimension = doc_embeddings.shape[1]
            index = faiss.IndexFlatIP(dimension)
            
            faiss.normalize_L2(doc_embeddings)
            faiss.normalize_L2(query_embedding)
            
            index.add(doc_embeddings)
            scores, indices = index.search(query_embedding, top_n)
            
            results = []
            for rank, (score, idx) in enumerate(zip(scores[0], indices[0])):
                if idx < 0: continue
                paper = papers_list[idx]
                results.append({
                    'id': paper['id'],
                    'title': paper['title'],
                    'authors': paper['authors'],
                    'department': paper['department'],
                    'score': float(round(score * 100, 2)),
                    'search_mode': 'semantic (vector)'
                })
            return results
        except Exception:
            pass

    # Fallback
    vectorizer = TfidfVectorizer(stop_words='english')
    tfidf_matrix = vectorizer.fit_transform(texts)
    query_vec = vectorizer.transform([query])
    
    sim = cosine_similarity(query_vec, tfidf_matrix).flatten()
    sorted_indices = sim.argsort()[::-1][:top_n]
    
    results = []
    for idx in sorted_indices:
        if sim[idx] == 0:
            continue
        paper = papers_list[idx]
        results.append({
            'id': paper['id'],
            'title': paper['title'],
            'authors': paper['authors'],
            'department': paper['department'],
            'score': float(round(sim[idx] * 100, 2)),
            'search_mode': 'semantic (TF-IDF fallback)'
        })
        
    return results
