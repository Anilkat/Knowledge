import numpy as np
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

def get_hybrid_book_recommendations(user_id, user_interests, books_list, borrowings_list, top_n=5):
    """
    Computes hybrid book recommendations: 50% Content-Based + 50% Collaborative Filtering.
    """
    # 1. Prepare dataframes
    df_books = pd.DataFrame(books_list)
    if df_books.empty:
        return []
        
    df_borrows = pd.DataFrame(borrowings_list)
    
    # Pre-allocate recommendation scores dataframe
    df_recs = df_books.copy()
    df_recs['content_score'] = 0.0
    df_recs['collab_score'] = 0.0
    df_recs['final_score'] = 0.0
    df_recs['explanation'] = "Popular in the library."
    
    # 2. Content-Based Filtering (based on book metadata and user interest)
    # Combine title, author, subject, category and keywords for the book profile
    df_books['metadata'] = (
        df_books['title'].fillna('') + " " +
        df_books['author'].fillna('') + " " +
        df_books['subject'].fillna('') + " " +
        df_books['category'].fillna('') + " " +
        df_books['keywords'].fillna('')
    )
    
    vectorizer = TfidfVectorizer(stop_words='english')
    tfidf_matrix = vectorizer.fit_transform(df_books['metadata'])
    
    # If the user has borrowed books, find their preferred content vectors
    user_borrowed_ids = []
    if not df_borrows.empty:
        user_borrows = df_borrows[df_borrows['user_id'] == user_id]
        user_borrowed_ids = user_borrows['book_id'].tolist()
        
    # User Profile Content Vector
    if user_borrowed_ids:
        # User profile is the average tf-idf vector of books they borrowed
        borrowed_indices = df_books[df_books['id'].isin(user_borrowed_ids)].index.tolist()
        if borrowed_indices:
            user_profile_vector = np.asarray(tfidf_matrix[borrowed_indices].mean(axis=0))
        else:
            user_profile_vector = vectorizer.transform([" ".join(user_interests)])
    else:
        # Cold start: construct user profile vector using their stated interests (e.g. department/major)
        user_profile_vector = vectorizer.transform([" ".join(user_interests)])
        
    content_sim = cosine_similarity(user_profile_vector, tfidf_matrix).flatten()
    df_recs['content_score'] = content_sim

    # 3. Collaborative Filtering (User-Based)
    has_collab = False
    if not df_borrows.empty and user_id in df_borrows['user_id'].unique():
        # Create user-item interaction matrix
        # rating is 1 if borrowed, or count of borrows
        interaction = df_borrows.groupby(['user_id', 'book_id']).size().reset_index(name='count')
        user_item_matrix = interaction.pivot(index='user_id', columns='book_id', values='count').fillna(0)
        
        if user_id in user_item_matrix.index:
            # Calculate user similarity matrix
            user_sim = cosine_similarity(user_item_matrix)
            user_sim_df = pd.DataFrame(user_sim, index=user_item_matrix.index, columns=user_item_matrix.index)
            
            # Get similar users
            sim_users = user_sim_df[user_id].drop(user_id)
            # Remove users with 0 similarity
            sim_users = sim_users[sim_users > 0]
            
            if not sim_users.empty:
                # Predict scores for items the user hasn't interacted with
                user_vector = user_item_matrix.loc[user_id]
                unborrowed_books = user_vector[user_vector == 0].index.tolist()
                
                if unborrowed_books:
                    predicted_scores = {}
                    for book_id in unborrowed_books:
                        if book_id in user_item_matrix.columns:
                            # Weighted average of similar users' borrowings
                            other_borrowings = user_item_matrix[book_id].drop(user_id)
                            # Dot product
                            score = np.dot(sim_users, other_borrowings.loc[sim_users.index]) / sim_users.sum()
                            predicted_scores[book_id] = score
                    
                    # Normalize collaborative scores to [0, 1]
                    if predicted_scores:
                        max_score = max(predicted_scores.values()) if max(predicted_scores.values()) > 0 else 1.0
                        for bid, score in predicted_scores.items():
                            df_recs.loc[df_recs['id'] == bid, 'collab_score'] = score / max_score
                        has_collab = True

    # 4. Hybrid Scoring (50% Content + 50% Collab)
    # If the user has collaborative scores, apply hybrid formula
    if has_collab:
        df_recs['final_score'] = 0.5 * df_recs['content_score'] + 0.5 * df_recs['collab_score']
    else:
        # Fallback to 100% Content for cold start / new users
        df_recs['final_score'] = df_recs['content_score']
        
    # 5. Explanations & Formatting
    results = []
    # Filter out already borrowed books
    df_recs = df_recs[~df_recs['id'].isin(user_borrowed_ids)]
    
    # Sort by score descending
    df_recs = df_recs.sort_values(by='final_score', ascending=False)
    
    for idx, row in df_recs.head(top_n).iterrows():
        exp = ""
        if has_collab and row['collab_score'] > 0.3:
            exp = "Students with similar reading profiles borrowed this book frequently."
        elif row['content_score'] > 0.4:
            exp = f"Matches your interest in topics related to '{row['subject']}'."
        else:
            exp = f"Highly rated book under '{row['category']}' category."
            
        results.append({
            'book_id': int(row['id']),
            'title': row['title'],
            'author': row['author'],
            'score': float(round(row['final_score'] * 100, 2)),
            'explanation': exp
        })
        
    return results


def get_paper_recommendations(user_id, user_dept, papers_list, downloads_list, top_n=5):
    """
    Computes research paper recommendations using TF-IDF + Cosine Similarity.
    """
    df_papers = pd.DataFrame(papers_list)
    if df_papers.empty:
        return []
        
    df_downloads = pd.DataFrame(downloads_list)
    
    # Content representation
    df_papers['metadata'] = (
        df_papers['title'].fillna('') + " " +
        df_papers['abstract'].fillna('') + " " +
        df_papers['keywords'].fillna('')
    )
    
    vectorizer = TfidfVectorizer(stop_words='english')
    tfidf_matrix = vectorizer.fit_transform(df_papers['metadata'])
    
    # Check user downloads history
    user_download_ids = []
    if not df_downloads.empty:
        user_downloads = df_downloads[df_downloads['user_id'] == user_id]
        user_download_ids = user_downloads['research_paper_id'].tolist()
        
    if user_download_ids:
        # Profile is the average TF-IDF vectors of downloaded papers
        downloaded_indices = df_papers[df_papers['id'].isin(user_download_ids)].index.tolist()
        if downloaded_indices:
            user_vector = np.asarray(tfidf_matrix[downloaded_indices].mean(axis=0))
        else:
            user_vector = vectorizer.transform([user_dept])
    else:
        # Department filter (cold start)
        user_vector = vectorizer.transform([user_dept])
        
    # Cosine similarity
    sim_scores = cosine_similarity(user_vector, tfidf_matrix).flatten()
    
    df_recs = df_papers.copy()
    df_recs['score'] = sim_scores
    
    # Filter out already downloaded papers
    df_recs = df_recs[~df_recs['id'].isin(user_download_ids)]
    
    # Sort
    df_recs = df_recs.sort_values(by='score', ascending=False)
    
    results = []
    for idx, row in df_recs.head(top_n).iterrows():
        # Explanation logic
        if user_download_ids:
            exp = "Related to your research downloads history."
        else:
            exp = f"Popular paper within your department: {user_dept}."
            
        results.append({
            'paper_id': int(row['id']),
            'title': row['title'],
            'authors': row['authors'],
            'score': float(round(row['score'] * 100, 2)),
            'explanation': exp
        })
        
    return results
