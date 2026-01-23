INSERT INTO users (email, password_hash, auth_provider)
VALUES
('driver1@parking.com', '$2y$10$gB4xkIY1gQ8P2bJjG5jz7e9pY8s7wA4M2Yy5S2r2gKQnGx3m7mZ7a', 'local'),
('driver2@parking.com', '$2y$10$gB4xkIY1gQ8P2bJjG5jz7e9pY8s7wA4M2Yy5S2r2gKQnGx3m7mZ7a', 'local');

-- Example spots (create as many as you want)
INSERT INTO spots (label) VALUES
('Spot #1'),('Spot #2'),('Spot #3'),('Spot #4'),('Spot #5');