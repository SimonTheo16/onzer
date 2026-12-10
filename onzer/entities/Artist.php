<?php

class Artist
{
	public function __construct(
		private ?int	$id,
		private string 	$name,
		private ?string	$avatarFile = null,
		private array	$albums 	= [],
	){}
	
	public function getId(): ?int { return $this->id; }
	
	public function getName() : string { return $this->name; }
	
	public function getAvatarUrl(): ?string 
	{ 
		if ($this->avatarFile === null)
			return 'images/artists/sans-portrait.svg';
		else
			return 'images/artists/' . $this->avatarFile;
	}
	public function getAvatarFile(): ?string
	{
		return $this->avatarFile;
	}
	
	public function ajouterAlbum(Album $album): void { $this->albums[] = $album; }
	
	public function __toString() : string { return $this->name; }
}


?>
