<?php

function validateAlbum(array $form, array $artists): ?string {
    if (trim($form['title']) === '') {
        return "Saisissez le titre de l'album.";
    }
    
    $year = filter_var($form['year'], FILTER_VALIDATE_INT);
    if ($year === false || $year < 1950 || $year > (int)date('Y')) {
        return "L'année doit être comprise entre 1950 et l'année en cours.";
    }
    
    $artistExists = false;
    foreach ($artists as $artist) {
        if ((string)$artist->getId() === (string)$form['artist_id']) {
            $artistExists = true;
            break;
        }
    }
    if (!$artistExists) {
        return "Choisissez un artiste.";
    }
    
    $validTracks = 0;
    foreach ($form['tracks'] as $track) {
        if (trim($track['title']) !== '') {
            $validTracks++;
            if (!preg_match('/^\d{2}:[0-5]\d$/', trim($track['duration']))) {
                return "La durée de chaque morceau s'écrit mm:ss.";
            }
        }
    }
    
    if ($validTracks === 0) {
        return "Ajoutez au moins un morceau.";
    }
        
    // Extrait de validateAlbum() dans core/validation.php — Règle 3 : Artiste
    $artistExists = false;
    foreach ($artists as $artist) {
        if ($artist->getId() === $artistId) {
            $artistExists = true;
            break;
        }
    }
    if (!$artistExists) {
        $errors['artist_id'] = 'Choisissez un artiste.';
    }
    
    return null; // Tout est valide
}

function albumFromForm(?int $id, array $form, array $artists, string $fileName): Album
{
    $tracks = [];
    foreach ($form['tracks'] as $track) {
        $title = trim($track['title'] ?? '');
        if ($title !== '') {
            $tracks[] = [
                'title' => $title,
                'duration' => trim($track['duration'] ?? ''),
            ];
        }
    }

    $artist = null;
    foreach ($artists as $a) {
        if ($a->getId() === (int) $form['artist_id']) {
            $artist = $a;
            break;
        }
    }

    return new Album(
        $id,
        trim($form['title']),
        (int) $form['year'],
        $artist,
        $fileName,
        $tracks
    );
}

?>