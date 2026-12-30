CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS news (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  summary TEXT NOT NULL,
  content LONGTEXT NOT NULL,
  category ENUM('Technology','Sports','Business','Entertainment','Education','World News') NOT NULL,
  author VARCHAR(120) NOT NULL,
  image_url VARCHAR(2048) NULL,
  source_url VARCHAR(2048) NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  published_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_news_status_date (status, published_at),
  INDEX idx_news_category (category)
) ENGINE=InnoDB;

-- Optional illustrative seed records. They are fictional demo content, not current news.
INSERT INTO news (title,summary,content,category,author,status,published_at)
VALUES
('How digital tools are changing everyday learning',
 'An illustrative overview of how online tools can support learning when used thoughtfully.',
 'This is demonstration content for the GetSkilled News Portal project. Replace it with verified, original and properly attributed reporting before public use.',
 'Education','GetSkilled Desk','published',NOW()),
('Small businesses and the digital marketplace',
 'A sample article describing how digital platforms can help small businesses reach customers.',
 'This is fictional sample content for testing the news portal. It does not describe a verified current event.',
 'Business','GetSkilled Desk','published',NOW());
