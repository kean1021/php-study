<?php
interface Notifier
{
    public function send(string $message): void;
}

class EmailNotifier implements Notifier
{
    public function send(string $message): void
    {
        echo "[이메일] {$message}\n";
    }
}

class SmsNotifier implements Notifier
{
    public function send(string $message): void
    {
        echo "[문자] {$message}\n";
    }
}

function notifyAll(array $notifiers, string $message): void
{
    foreach ($notifiers as $notifier){
        $notifier->send($message);
    }
}

notifyAll([new EmailNotifier(), new SmsNotifier()], "주문이 완료되었습니다.");