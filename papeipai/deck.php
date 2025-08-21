<?php
require_once 'cardSuit.php';
require_once 'cardRank.php';
require_once 'card.php';

class Deck {
    private array $cards;

    public function __construct() {
        $this->cards = [];
        $this->initializeDeck();
    }

    private function initializeDeck(): void {
        foreach (CardSuit::cases() as $suit) {
            foreach (CardRank::cases() as $rank) {
                $this->cards[] = new Card($rank, $suit);
            }
        }
    }

    public function shuffle(): void {
        shuffle($this->cards);
    }

    public function drawCard(): ?Card {
        return array_pop($this->cards);
    }

    public function getCards(): array {
        return $this->cards;
    }
}