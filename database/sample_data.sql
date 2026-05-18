USE social_app;
-- Default password for ALL demo users: password123
INSERT INTO users (username,email,password,bio) VALUES
('admin','admin@social.app','$2y$10$YsXbLEYD9Ezcpi91lJ1U5e7LOCm5m.ljccZF3LJXYBOXkbDeH2s7K','Site administrator'),
('alice','alice@social.app','$2y$10$YsXbLEYD9Ezcpi91lJ1U5e7LOCm5m.ljccZF3LJXYBOXkbDeH2s7K','Hello, I am Alice'),
('bob','bob@social.app','$2y$10$YsXbLEYD9Ezcpi91lJ1U5e7LOCm5m.ljccZF3LJXYBOXkbDeH2s7K','Bob here'),
('carol','carol@social.app','$2y$10$YsXbLEYD9Ezcpi91lJ1U5e7LOCm5m.ljccZF3LJXYBOXkbDeH2s7K','Carol joined!');

INSERT INTO admins (user_id, role) VALUES (1,'superadmin');

INSERT INTO communities (name, description, created_by) VALUES
('technology','All things tech and gadgets',1),
('gaming','Video games discussion',2),
('memes','Funny memes and jokes',3),
('news','Latest news around the world',1);

INSERT INTO community_members (community_id,user_id,is_moderator) VALUES
(1,1,1),(1,2,0),(1,3,0),(2,2,1),(2,3,0),(3,3,1),(3,4,0),(4,1,1),(4,4,0);

INSERT INTO posts (user_id,community_id,title,type,content,link) VALUES
(2,1,'Welcome to the technology community!','text','Share your latest tech finds here.',NULL),
(3,2,'Best games of 2024?','text','What are your top picks?',NULL),
(4,3,'When code compiles first try','text','Best feeling ever.',NULL),
(1,4,'Breaking news: new PHP release','link',NULL,'https://www.php.net');

INSERT INTO comments (post_id,user_id,parent_id,content) VALUES
(1,3,NULL,'Great post!'),
(1,4,1,'Agreed!'),
(2,2,NULL,'I loved Baldurs Gate 3'),
(3,1,NULL,'Haha so true');

INSERT INTO votes (user_id,post_id,vote_type) VALUES
(1,1,1),(3,1,1),(4,1,1),(2,2,1),(1,3,1),(2,3,1);

INSERT INTO tags (name) VALUES ('php'),('mysql'),('reddit'),('news');
