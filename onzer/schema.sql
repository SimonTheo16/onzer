DROP TABLE IF EXISTS album;
DROP TABLE IF EXISTS artist;
DROP TABLE IF EXISTS users;

CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE artist (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    avatar_file VARCHAR(255)
);

CREATE TABLE album (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    year INTEGER NOT NULL,
    artist_id INTEGER NOT NULL REFERENCES artist (id),
    cover_file VARCHAR(255) NOT NULL,
    tracks TEXT NOT NULL
);

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_admin BOOLEAN NOT NULL DEFAULT FALSE
);

INSERT INTO users (first_name, last_name, email, password_hash, is_admin) VALUES
    ('Alain', 'Ministration', 'admin@onzer.local', crypt('Admin123!', gen_salt('bf', 10)), TRUE),
    ('Ulysse', 'Sateur', 'user@onzer.local', crypt('User123!', gen_salt('bf', 10)), FALSE);

INSERT INTO artist (name, avatar_file) VALUES
    ('SSH', 'ssh.png'),
    ('Maitre Git', 'maitre-git.png'),
    ('Katy Query', 'katy-query.png'),
    ('Loopal', 'loopal.png');

INSERT INTO album (title, year, artist_id, cover_file, tracks) VALUES
    ('Rootkit', 2019, 1, 'rootkit-ssh.png', '[{"title":"Champs chiffrés","duration":"03:42"},{"title":"Auto.exe","duration":"02:58"},{"title":"MySQL Day","duration":"04:11"},{"title":"Go More RAM","duration":"03:27"}]'),
    ('Couche 7', 2015, 1, 'couche-7-ssh.png', '[{"title":"AES-7","duration":"03:35"},{"title":"Fichier","duration":"03:51"},{"title":"Allô, modem","duration":"04:06"},{"title":"Inter-loop","duration":"02:49"}]'),
    ('J''me push', 2013, 2, 'j-me-push-maitre-git.png', '[{"title":"Sappés comme Java","duration":"03:18"},{"title":"Est-ce que tu merges ?","duration":"03:46"},{"title":"Zom-bit","duration":"04:02"},{"title":"Build brisé","duration":"02:57"}]'),
    ('Beta', 2013, 2, 'beta-maitre-git.png', '[{"title":"Tout commit","duration":"03:29"},{"title":"Laissez compiler","duration":"03:54"},{"title":"Warnings Style","duration":"02:44"},{"title":"Tu vas me linker","duration":"04:15"}]'),
    ('I Queried a View', 2008, 3, 'i-queried-a-view-katy-query.png', '[{"title":"Hot N Code","duration":"03:37"},{"title":"Linking of You","duration":"04:01"},{"title":"Waking Up in Vagrant","duration":"03:22"},{"title":"URL So Grey","duration":"03:48"}]'),
    ('Trop bool', 2018, 4, 'trop-bool-loopal.png', '[{"title":"1000 CSS","duration":"03:16"},{"title":"UI Design","duration":"03:43"},{"title":"Beau l’algo","duration":"03:58"},{"title":"DOMs","duration":"02:51"}]');

update
