<?php

abstract class Player
{
    protected string $name = '';
    private array $cards = [];
    private int $score = 0;
    private bool $hasExchanged = false;
    private ?int $exchangeWith = null;
    private ?int $exchangeRoundsLeft = null;

    abstract public function wantsToExchange(): bool;
    abstract public function getExchangeTarget(int $selfIndex, int $playerCount): int;
    abstract public function name(): void;

    public function setHasExchanged(bool $value): void
    {
        $this->hasExchanged = $value;
    }
    public function getHasExchanged(): bool
    {
        return $this->hasExchanged;
    }

    public function setExchangeWith(?int $index): void
    {
        $this->exchangeWith = $index;
    }
    public function getExchangeWith(): ?int
    {
        return $this->exchangeWith;
    }

    public function setExchangeRoundsLeft(?int $rounds): void
    {
        $this->exchangeRoundsLeft = $rounds;
    }
    public function getExchangeRoundsLeft(): ?int
    {
        return $this->exchangeRoundsLeft;
    }

    public function addCard(Card $card): void
    {
        $this->cards[] = $card;
    }

    public function addScore(): void
    {
        $this->score += 1;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function show(): Card
    {
        return array_pop($this->cards);
    }
    public function getCards()
    {
        return $this->cards;
    }
    public function substituteCards($cards)
    {
        $this->cards = $cards;
    }

    public function getName(): string
    {
        return $this->name;
    }
}


class Human extends Player
{
    // public function addCard(Card $card): void {
    //     $this->cards[] = $card;
    // }

    public function name(): void
    {
        $this->name = readline("Enter your name: ");
    }

    public function wantsToExchange(): bool
    {
        $input = trim(readline("Do you want to exchange cards? (yes/no): "));

        if (empty($input)) {
            echo "Input cannot be empty. Please try again.\n";
            return $this->wantsToExchange();
        }

        return strtolower($input) === 'yes';
    }

    public function getExchangeTarget(int $selfIndex, int $playerCount): int
    {
        $target = (int)readline("Enter the index of the player you want to exchange cards with (0-" . ($playerCount - 1) . ", not $selfIndex): ");
        if ($target < 0 || $target >= $playerCount || $target === $selfIndex) {
            echo "Invalid index. Please try again.\n";
            return $this->getExchangeTarget($selfIndex, $playerCount);
        }
        return $target;
    }
}



class AI extends Player
{
    public function name(): void
    {
        $this->name = "AI Player " . rand(1, 100);
    }

    public function wantsToExchange(): bool
    {
        return array_rand([true, false]);
    }

    public function getExchangeTarget(int $selfIndex, int $playerCount): int
    {
        $choices = array_diff(range(0, $playerCount - 1), [$selfIndex]);
        return $choices[array_rand($choices)];
    }
}
