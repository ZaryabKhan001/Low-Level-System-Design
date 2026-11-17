<?php

interface ISubscriber
{
    public function update(): void;
}

interface IChannel
{
    public function subscribe(ISubscriber $s): void;
    public function unSubscribe(ISubscriber $s): void;
    public function notifySubscribers(): void;
}

class Channel implements IChannel
{
    private array $subscribers;
    private string $name;
    private string $latestVideo;

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->subscribers = array();
        $this->latestVideo = "";
    }

    public function subscribe(ISubscriber $s): void
    {
        $this->subscribers[] = $s;
    }

    public function unSubscribe(ISubscriber $s): void
    {
        $this->subscribers = array_filter(
            $this->subscribers,
            fn($subscriber) => $subscriber !== $s
        );
    }

    public function notifySubscribers(): void
    {
        foreach ($this->subscribers as $subscriber) {
            $subscriber->update();
        }
    }

    public function uploadVideo(string $title): void
    {
        $this->latestVideo = $title;
        echo "[" . $this->name . " uploaded \"" . $title . "\"]";
        $this->notifySubscribers();
    }

    public function getVideoData(): string
    {
        return "\nCheckout our new Video : " . $this->latestVideo . "\n";
    }
}

class Subscriber implements ISubscriber
{
    private string $name;
    private Channel $channel;

    public function __construct(string $name, Channel $channel)
    {
        $this->name = $name;
        $this->channel = $channel;
    }

    public function update(): void
    {
        echo "Hey " . $this->name . ", " . $this->channel->getVideoData();
    }
}

$channel = new Channel("CoderArmy");

$subs1 = new Subscriber("Varun", $channel);
$subs2 = new Subscriber("Tarun", $channel);

// Varun and Tarun subscribe to CoderArmy
$channel->subscribe($subs1);
$channel->subscribe($subs2);

// Upload a video: both Varun and Tarun are notified
$channel->uploadVideo("Observer Pattern Tutorial");

// Varun unsubscribes; Tarun remains subscribed
$channel->unsubscribe($subs1);

// Upload another video: only Tarun is notified
$channel->uploadVideo("Decorator Pattern Tutorial");
