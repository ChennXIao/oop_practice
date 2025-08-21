<?php
enum CardSuit: string {
    case HEART = 'Heart';
    case DIAMOND = 'Diamond';
    case CLUB = 'Club';
    case SPADE = 'Spade';

    public function rank(): int {
        return match($this) {
            CardSuit::HEART => 3,
            CardSuit::DIAMOND => 2,
            CardSuit::CLUB => 1,
            CardSuit::SPADE => 4,
        };
    }
}