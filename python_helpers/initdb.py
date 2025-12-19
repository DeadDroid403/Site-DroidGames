import os
import pymysql
import warnings

DB_CONFIG = {
    "host": os.getenv("MYSQL_HOST", "mysql"),   # default for docker-compose
    "user": os.getenv("MYSQL_USER"),
    "password": os.getenv("MYSQL_PASSWORD"),
    "database": os.getenv("MYSQL_DATABASE"),
    "port": int(os.getenv("MYSQL_PORT", 3306)),
    "charset": "utf8mb4",
    "autocommit": True,
}

# 1. USERS TABLE
CREATE_TABLE_USERS = """
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
"""

# 2. QUESTIONS TABLE (Now includes content_hash in definition)
CREATE_TABLE_QUESTIONS = """
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    topic VARCHAR(50),
    difficulty VARCHAR(20),
    question TEXT NOT NULL,
    a TEXT NOT NULL,
    b TEXT NOT NULL,
    c TEXT NOT NULL,
    d TEXT NOT NULL,
    answer CHAR(1) NOT NULL,
    content_hash VARCHAR(32),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE INDEX idx_content_hash (content_hash),
    INDEX idx_topic_diff (topic, difficulty)
);
"""

# 3. USER SOLVED TRACKING TABLE
CREATE_TABLE_USER_SOLVED = """
CREATE TABLE IF NOT EXISTS user_solved_questions (
    user_id INT NOT NULL,
    question_id INT NOT NULL,
    solved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, question_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);
"""

def main():
    missing = [k for k, v in DB_CONFIG.items() if v is None]
    if missing:
        raise RuntimeError(f"Missing required environment variables: {missing}")

    conn = pymysql.connect(**DB_CONFIG)
    try:
        with conn.cursor() as cursor:
            print("--- Checking Tables ---")
            
            # Create Base Tables
            cursor.execute(CREATE_TABLE_USERS)
            print("✅ users table ready")
            
            cursor.execute(CREATE_TABLE_QUESTIONS)
            print("✅ questions table ready")

            cursor.execute(CREATE_TABLE_USER_SOLVED)
            print("✅ user_solved_questions table ready")

            # --- MIGRATION CHECKS (For existing databases) ---
            print("--- Checking Columns & Indexes ---")
            
            # Check/Add 'content_hash' column if missing (Safety for old DBs)
            try:
                cursor.execute("ALTER TABLE questions ADD COLUMN content_hash VARCHAR(32);")
                print("   -> Added missing 'content_hash' column")
            except pymysql.err.OperationalError as e:
                if e.args[0] == 1060: # Duplicate column name code
                    print("   -> 'content_hash' column already exists")
                else:
                    raise e

            # Check/Add Index on content_hash
            try:
                cursor.execute("CREATE UNIQUE INDEX idx_content_hash ON questions (content_hash);")
                print("   -> Created index 'idx_content_hash'")
            except pymysql.err.OperationalError as e:
                if e.args[0] == 1061: # Duplicate key name code
                    print("   -> 'idx_content_hash' already exists")
                else:
                    raise e

            # Check/Add Index on topic, difficulty
            try:
                cursor.execute("CREATE INDEX idx_topic_diff ON questions (topic, difficulty);")
                print("   -> Created index 'idx_topic_diff'")
            except pymysql.err.OperationalError as e:
                if e.args[0] == 1061: # Duplicate key name code
                    print("   -> 'idx_topic_diff' already exists")
                else:
                    raise e

            print("\nDatabase initialization complete.")

    finally:
        conn.close()

if __name__ == "__main__":
    main()