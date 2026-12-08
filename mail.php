<?php
declare(strict_types=1);
/** Deliver after checkout commits. The SMTP option is intentionally local-test only. */
function sendReceipt(array $config, string $recipient, int $order, string $total): bool {
    $subject = "Sarawak Heritage Market receipt #$order";
    $body = "Order #$order confirmed. Total: RM $total\r\n";
    $mail = $config['mail'] ?? ['transport'=>'mail'];
    if (($mail['transport'] ?? 'mail') === 'mail') return mail($recipient,$subject,$body);
    if (($mail['transport'] ?? '') !== 'smtp-local' || !in_array($mail['host'] ?? '',['127.0.0.1','localhost','::1'],true)) throw new RuntimeException('Only localhost SMTP is supported for test mail.');
    $sender = $mail['from'] ?? 'receipts@example.test';
    if (!filter_var($sender,FILTER_VALIDATE_EMAIL) || !filter_var($recipient,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid email address.');
    $socket = stream_socket_client('tcp://'.$mail['host'].':'.(int)($mail['port'] ?? 1025),$errno,$error,5);
    if (!$socket) throw new RuntimeException('Test mail service unavailable.');
    stream_set_timeout($socket,5);
    $read = static function() use ($socket): void {
        do { $line=fgets($socket); if ($line===false) throw new RuntimeException('SMTP response missing.'); $more=isset($line[3]) && $line[3]==='-'; } while ($more);
        if ((int)substr($line,0,1)>=4) throw new RuntimeException('SMTP rejected message.');
    };
    $send = static function(string $command) use ($socket,$read): void { fwrite($socket,$command."\r\n"); $read(); };
    try {
        $read(); $send('EHLO localhost'); $send('MAIL FROM:<'.$sender.'>'); $send('RCPT TO:<'.$recipient.'>'); $send('DATA');
        $send('From: '.$sender."\r\nTo: ".$recipient."\r\nSubject: ".$subject."\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n".$body."\r\n.");
        $send('QUIT'); return true;
    } finally { fclose($socket); }
}
