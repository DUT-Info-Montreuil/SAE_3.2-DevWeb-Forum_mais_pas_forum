<?php

Class Message
{
    private int $id_discussion;
    private int $id_createur;
    private string $contenue;
    private int $id_message;
    private string $date_message;

    public function __construct(int $id_message, int $id_createur, string $contenue, int $id_discussion, string $date_message)
    {
        $this->id_discussion = $id_discussion;
        $this->id_createur = $id_createur;
        $this->contenue = $contenue;
        $this->id_message = $id_message;
        $this->date_message = $date_message;
    }

    public function getIdDiscussion(): int
    {
        return $this->id_discussion;
    }

    public function getIdCreateur(): int
    {
        return $this->id_createur;
    }

    public function getContenueMessage(): string
    {
        return $this->contenue;
    }

    public function getIdMessage(): int
    {
        return $this->id_message;
    }

    public function getDateMessage(): string
    {
        return $this->date_message;
    }


}