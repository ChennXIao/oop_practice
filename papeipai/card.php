<?php
class Card {
    private CardRank $rank;
    private CardSuit $suit;

    public function __construct(CardRank $rank, CardSuit $suit) {
        $this->rank = $rank;
        $this->suit = $suit;
    }

    public function getRank(): CardRank {
        return $this->rank;
    }

    public function getSuit(): CardSuit {
        return $this->suit;
    }
}
