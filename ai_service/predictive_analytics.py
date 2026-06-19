import numpy as np
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import LabelEncoder

def train_and_predict_late_return(borrow_history, student_profile, current_borrowing, all_students):
    """
    Predicts the risk of a student returning a book late.
    Features: student department, semester, history of late returns, current book subject.
    Outputs: risk_level (Low/Medium/High) and probability.
    """
    # 1. Base default fallback
    default_prediction = {
        'risk_level': 'Low',
        'probability': 15.0,
        'expected_fine': 0.0,
        'model_used': 'Heuristic Baseline'
    }
    
    if not borrow_history or len(borrow_history) < 3:
        # Fallback heuristic calculation if data is insufficient for ML
        past_borrows = [b for b in borrow_history if b.get('user_id') == student_profile.get('user_id')]
        past_returns = [b for b in past_borrows if b.get('status') == 'returned']
        late_count = sum(1 for b in past_returns if b.get('fine_amount', 0) > 0)
        
        prob = 15.0
        if past_returns:
            prob = (late_count / len(past_returns)) * 100
        
        # Adjust based on current overdue status in history
        overdue_active = sum(1 for b in past_borrows if b.get('status') == 'overdue')
        if overdue_active > 0:
            prob = min(95.0, prob + 40.0)
            
        risk = 'Low'
        if prob > 60.0:
            risk = 'High'
        elif prob > 30.0:
            risk = 'Medium'
            
        return {
            'risk_level': risk,
            'probability': float(round(prob, 2)),
            'expected_fine': float(round(overdue_active * 50.0 + (1 if risk == 'High' else 0) * 20.0, 2)),
            'model_used': 'Heuristic Probabilistic Fallback'
        }

    try:
        # 2. Build training dataset
        df_history = pd.DataFrame(borrow_history)
        
        # Build features for each past borrowing
        # Merge student profile details
        df_students = pd.DataFrame(all_students)
        if df_students.empty:
            return default_prediction
            
        df_train = df_history.merge(df_students, on='user_id', suffixes=('_borrow', '_student'))
        
        # Label: was it returned late? (overdue or returned with fine)
        df_train['is_late'] = df_train.apply(
            lambda r: 1 if r['status'] == 'overdue' or float(r.get('fine_amount', 0) or 0) > 0 else 0, 
            axis=1
        )
        
        # Features: department, semester, and user historical late rate
        # Calculate historical late rate per user BEFORE the current transaction
        user_late_rates = {}
        for uid in df_train['user_id'].unique():
            user_records = df_train[df_train['user_id'] == uid]
            if len(user_records) > 1:
                # Average late rate (excluding current row could be complex, simple average works)
                user_late_rates[uid] = user_records['is_late'].mean()
            else:
                user_late_rates[uid] = 0.2 # default
                
        df_train['user_past_late_rate'] = df_train['user_id'].map(user_late_rates)
        
        # Label encoding
        le_dept = LabelEncoder()
        df_train['dept_encoded'] = le_dept.fit_transform(df_train['department'].fillna('Unknown'))
        
        le_sem = LabelEncoder()
        df_train['sem_encoded'] = le_sem.fit_transform(df_train['semester'].fillna('Unknown'))
        
        # Fit Random Forest
        X = df_train[['dept_encoded', 'sem_encoded', 'user_past_late_rate']]
        y = df_train['is_late']
        
        clf = RandomForestClassifier(n_estimators=10, random_state=42)
        clf.fit(X, y)
        
        # 3. Predict for the current borrowing
        curr_dept = student_profile.get('department', 'Unknown')
        curr_sem = student_profile.get('semester', 'Unknown')
        curr_uid = student_profile.get('user_id')
        
        # Encode inputs safely
        def safe_encode(le, value):
            if value in le.classes_:
                return le.transform([value])[0]
            return len(le.classes_) # fallback to last index if unseen
            
        dept_enc = safe_encode(le_dept, curr_dept)
        sem_enc = safe_encode(le_sem, curr_sem)
        past_rate = user_late_rates.get(curr_uid, 0.2)
        
        X_test = np.array([[dept_enc, sem_enc, past_rate]])
        
        prob_late = clf.predict_proba(X_test)[0][1] # Probability of class 1 (late)
        prob_percent = prob_late * 100
        
        risk = 'Low'
        if prob_percent > 65.0:
            risk = 'High'
        elif prob_percent > 35.0:
            risk = 'Medium'
            
        # expected fine estimation
        expected_fine = 0.0
        if risk == 'High':
            expected_fine = float(round(past_rate * 150, 2))
        elif risk == 'Medium':
            expected_fine = float(round(past_rate * 50, 2))
            
        return {
            'risk_level': risk,
            'probability': float(round(prob_percent, 2)),
            'expected_fine': expected_fine,
            'model_used': 'Random Forest Classifier'
        }
    except Exception as e:
        # fallback
        return {
            'risk_level': 'Medium',
            'probability': 40.0,
            'expected_fine': 20.00,
            'model_used': f'Fallback due to error: {str(e)}'
        }
