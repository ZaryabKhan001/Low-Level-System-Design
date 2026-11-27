<?php

//* Interface of main Component
interface Character
{
    public function getPossibilities(): string;
};

//* Concrete Component
class Mario implements Character
{
    public function getPossibilities(): string
    {
        return "Mario";
    }
};

//* Character Decorator is an Abstract class
abstract class CharacterDecorator implements Character
{
    protected Character $character;

    public function __construct(Character $character)
    {
        $this->character = $character;
    }
};

//* Concrete Decorator: Height-Increasing Power-Up
class HeightUp extends CharacterDecorator
{
    public function getPossibilities(): string
    {
        return $this->character->getPossibilities() . " with HeightUp";
    }
};

//* Concrete Decorator: Gun Shooting Power-Up
class GunPowerUp extends CharacterDecorator
{
    public function getPossibilities(): string
    {
        return $this->character->getPossibilities() . " with Gun";
    }
};

//* Concrete Decorator: Star Power-Up
class StarPowerUp extends CharacterDecorator
{
    public function getPossibilities(): string
    {
        return $this->character->getPossibilities() . " with Star Power (Limited Time)";
    }
};

//* Create a basic Mario character
$mario = new Mario();

echo "Basic Character: " . $mario->getPossibilities() . PHP_EOL;

//* Decorate Mario with HeightUp
$mario = new HeightUp($mario);

echo "After HeightUp: " . $mario->getPossibilities() . PHP_EOL;

//* Decorate Mario with GunPowerUp
$mario = new GunPowerUp($mario);

echo "After GunPowerUp: " . $mario->getPossibilities() . PHP_EOL;

//* Decorate Mario with StarPowerUp
$mario = new StarPowerUp($mario);

echo "After StarPowerUp: " . $mario->getPossibilities() . PHP_EOL;

