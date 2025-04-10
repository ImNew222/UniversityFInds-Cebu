import pandas as pd # Import pandas
from flask import Flask, request, jsonify
from flask_cors import CORS
import os # Import os to construct file path

# Initialize Flask app
app = Flask(__name__)
CORS(app) # Enable CORS

# --- Load Data ONCE when the app starts ---
DATA_FILE = 'cebu_programs.csv'
programs_df = None # Initialize DataFrame variable

try:
    # Construct the full path relative to this script file
    base_dir = os.path.dirname(os.path.abspath(__file__))
    csv_path = os.path.join(base_dir, DATA_FILE)
    print(f"Attempting to load data from: {csv_path}") # Log path
    programs_df = pd.read_csv(csv_path)
    print(f"Successfully loaded {len(programs_df)} programs from {DATA_FILE}")

    # --- Data Cleaning (Example - adjust as needed) ---
    # Convert related_skills from string to list of strings, handle potential NaN
    def split_skills(skill_string):
        if pd.isna(skill_string):
            return []
        return [skill.strip().lower() for skill in str(skill_string).split(',')]

    programs_df['related_skills_list'] = programs_df['related_skills'].apply(split_skills)
    # ----------------------------------------------------

except FileNotFoundError:
    print(f"ERROR: Data file '{DATA_FILE}' not found at {csv_path}. Serving empty recommendations.")
except Exception as e:
    print(f"ERROR: Failed to load or process data file '{DATA_FILE}'. Error: {e}")
    # Optional: Raise the error or handle it more gracefully
    # raise e # Uncomment to stop the app if data loading fails critically

# --- Default recommendations if data loading fails or no match ---
default_recommendations = [
    {"program_name": "Default Suggestion", "university_name": "N/A", "description": "Could not find specific matches. Consider broadening your search or exploring general fields."}
]
# -----------------------------------------------------------


# --- Recommendation Endpoint ---
@app.route('/recommend', methods=['GET'])
def recommend():
    # Get skills from query parameters (e.g., /recommend?skills=art,technology)
    skills_input = request.args.get('skills', default="", type=str)
    # Convert input skills to lowercase list, handle empty input
    input_skills_list = []
    if skills_input:
         input_skills_list = [skill.strip().lower() for skill in skills_input.split(',') if skill.strip()]

    print(f"Received skills: {input_skills_list}") # Log received skills

    recommended_programs = []

    # Check if data loaded successfully
    if programs_df is not None and not programs_df.empty:
        # --- Simple Recommendation Logic: Match ANY input skill ---
        for index, row in programs_df.iterrows():
            program_skills = row['related_skills_list']
            # Check if any input skill is present in this program's skill list
            if any(skill in program_skills for skill in input_skills_list):
                # Add relevant details to the results
                recommended_programs.append({
                    "program_name": row.get('program_name', 'N/A'),
                    "university_name": row.get('university_name', 'N/A'),
                    "related_skills": row.get('related_skills', 'N/A'),
                    "career_paths": row.get('career_paths', 'N/A'),
                    "description": row.get('description', 'N/A'),
                    "matched_skills": [s for s in input_skills_list if s in program_skills] # Show which skills matched

                })
        # ---------------------------------------------------------
    else:
         # If DataFrame didn't load, maybe log an error or warning
         print("Warning: programs_df is None or empty. Returning default recommendations.")
         # Keep recommended_programs empty or assign defaults here if preferred

    # If no specific matches found after checking, use defaults
    if not recommended_programs and input_skills_list: # Only use defaults if skills were provided but no match found
        print("No specific matches found, returning default recommendations.")
        final_recommendations = default_recommendations
    elif not input_skills_list: # If no skills were input
         print("No input skills provided, returning default recommendations.")
         final_recommendations = default_recommendations
    else:
        # Use the programs found
        final_recommendations = recommended_programs


    # Return the recommendations as JSON
    return jsonify({
        "received_skills": input_skills_list,
        "recommendations": final_recommendations
    })

# Run the app if this script is executed directly
if __name__ == '__main__':
    # Use host='0.0.0.0' inside Docker container
    # Use the port mapped in docker run (e.g., 8888)
    # Keep debug=True for development inside container
    app.run(host='0.0.0.0', port=8888, debug=True)