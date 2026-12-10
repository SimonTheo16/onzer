<?php

class Album
{
	public function __construct(
		private ?int	  	$id,
		private string 	$title,
		private int		$year,
		private Artist	$artist,
		private string 	$fileName,
		private array	$tracks = [],
	){}
	
	public function getId(): int { return $this->id; }
	
	public function getTitle() : string { return $this->title; }
	
	public function getYear() : string { return $this->year; }
	
	public function getArtist() : Artist { return $this->artist; }
	
	public function getCover(): string { return $this->fileName; }
	
	public function getCoverURL() : string { return POCHETTES_BASE_URL.$this->fileName; }

	public function getFileName() : string { return $this->fileName; }
	
	public function getTracks(): array { return $this->tracks; }
												 
	public function __toString() : string { return $this->titre." (".$this->annee.") ".$this->artiste; }
}

?>
