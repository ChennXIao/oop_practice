<?php
require_once 'deck.php';
require_once 'card.php';
require_once 'cardSuit.php';
require_once 'cardRank.php';

class Game
{
    private array $players = [];
    private Deck $deck;

    public function __construct(array $players)
    {
        if (count($players) !== 4) {
            throw new Exception("Game requires exactly 4 players.");
        }
        $this->players = $players;
    }

    public function start()
    {
        echo "Game started between 4 players.\n";
        $this->deck = new Deck();

        foreach ($this->players as $player) {
            $player->name();
        }

        $this->deck->shuffle();

        while (count($this->deck->getCards()) > 0) {
            foreach ($this->players as $player) {
                if (count($this->deck->getCards()) > 0) {
                    $player->addCard($this->deck->drawCard());
                }
            }
        }

        $round = 1;

        while ($round <= intdiv(52, 4)) {

            $playedCards = [];
            foreach ($this->players as $i => $player) {
                if (!$player->getHasExchanged()) {
                    $wantExchange = $player->wantsToExchange();
                    if ($wantExchange) {
                        $targetIndex = $player->getExchangeTarget($i, count($this->players));

                        // 交換手牌
                        $tmp = $player->getCards();
                        $player->substituteCards($this->players[$targetIndex]->getCards());
                        $this->players[$targetIndex]->substituteCards($tmp);

                        // 紀錄交換
                        echo "Player " . ($i + 1) . " exchanges cards with Player " . ($targetIndex + 1) . ".\n";
                        $player->setHasExchanged(true);
                        $player->setExchangeWith($targetIndex);
                        $player->setExchangeRoundsLeft(3);

                        $this->players[$targetIndex]->setExchangeWith($i);
                        $this->players[$targetIndex]->setExchangeRoundsLeft(3);
                    }
                }

                if ($player->getExchangeWith() !== null) {
                    $leftRounds = $player->getExchangeRoundsLeft();
                    $player->setExchangeRoundsLeft($leftRounds - 1);
                    if ($player->getExchangeRoundsLeft() === 0) {
                        // 換回手牌
                        echo "changeefwefwefwe\n";
                        $other = $player->getExchangeWith();
                        $tmp = $player->getCards();

                        $player->substituteCards($this->players[$other]->getCards());
                        $this->players[$other]->substituteCards($tmp);

                        $player->setExchangeWith(null);
                        $player->setExchangeRoundsLeft(null);
                        $this->players[$other]->setExchangeWith(null);
                        $this->players[$other]->setExchangeRoundsLeft(null);
                    }
                }

                if (count($player->getCards()) === 0) {
                    echo "No more cards to play for one of the players.\n";
                    break;
                }
                $playedCards[] = $player->show();
            }

            $winnerIndex = 0;
            echo "Player " . ($this->players[0]->getName()) . " played: " . $playedCards[0]->getRank()->name . " of " . $playedCards[0]->getSuit()->value . "\n";

            for ($i = 1; $i < count($playedCards); $i++) {
                echo "Player " . ($i) . " played: " . $playedCards[$i]->getRank()->name . " of " . $playedCards[$i]->getSuit()->value . "\n";
                if (
                    $playedCards[$i]->getRank()->value > $playedCards[$winnerIndex]->getRank()->value ||
                    (
                        $playedCards[$i]->getRank()->value === $playedCards[$winnerIndex]->getRank()->value &&
                        $playedCards[$i]->getSuit()->rank() > $playedCards[$winnerIndex]->getSuit()->rank()
                    )
                ) {
                    $winnerIndex = $i;
                }
            }

            // 每輪結束後
            $this->players[$winnerIndex]->addScore();
            echo "Round $round: Player " . ($this->players[$winnerIndex]->getName()) . " wins.\n";
            $round++;
        }

        // Show final scores
        $finalWinnerIndex = 0;
        for ($i = 1; $i < count($this->players); $i++) {
            if ($this->players[$i]->getScore() > $this->players[$finalWinnerIndex]->getScore()) {
                $finalWinnerIndex = $i;
            }
        }

        echo "==== Game over! ====\n";
        echo "Player " . ($this->players[$finalWinnerIndex]->getName()) . " wins with score: " . $this->players[$finalWinnerIndex]->getScore() . "\n";

        echo "Final scores:\n";
        foreach ($this->players as $i => $player) {
            echo "Player " . $player->getName() . " score: " . $player->getScore() . "\n";
        }
    }
}
