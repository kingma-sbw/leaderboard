<?php declare(strict_types=1);
namespace Sbw\Leaderboard;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Kingsoft\Db\Database as Database;

class EmailNotifier
{
    private PHPMailer $mail;
    private int       $success = 0;
    private int       $failed  = 0;

    public function __construct()
    {
        try {
            $this->mail = new PHPMailer( true );

            $this->mail->isSMTP();
            $this->mail->Host       = SETTINGS['mail']['host'];
            $this->mail->Port       = SETTINGS['mail']['port'];
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = SETTINGS['mail']['username'];
            $this->mail->Password   = SETTINGS['mail']['password'];
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->CharSet    = "UTF-8";
            $this->mail->setFrom( SETTINGS['mail']['fromEmail'], SETTINGS['mail']['fromName'] );
        } catch ( Exception $e ) {
            LOG->alert( "Mail setup error: " . $e->getMessage() );
        }
    }

    public function sendNotifications(): void
    {
        try {
            $db   = Database::getConnection();
            $rows = $db->query(
                "select `id`, `board_name`, `email` from `board_request` where `notified` is null" )
                ->fetchAll( \PDO::FETCH_ASSOC );
            $markNotified = $db->prepare( "update `board_request` set `notified` = now() where `id` = :id" );
        } catch ( \Throwable $e ) {
            LOG->alert( "Database error: " . $e->getMessage() );
            return;
        }
        LOG->debug( "start notifications", [ "count" => count( $rows ) ] );

        foreach( $rows as $request ) {
            try {
                $board             = new \Sbw\Leaderboard\Board();
                $board->board_name = $request["board_name"];
                $board->freeze();

                $this->sendNotification( $request, $board );

                // only mark as notified once the mail has actually been sent
                $markNotified->execute( [ ':id' => $request["id"] ] );
                $this->success++;
            } catch ( \Throwable $e ) {
                $this->failed++;
                LOG->alert( "Notification failed", [ "id" => $request["id"], "error" => $e->getMessage() ] );
            }
        }
        LOG->info( "notifications done", [ "sent" => $this->success, "failed" => $this->failed ] );
    }
    private function sendNotification( array $request, \Sbw\Leaderboard\Board $board ): void
    {
        $body = <<<EOT
        Hallo {$request["board_name"]},
        Wir haben Deine Anfrage für die Board-Reservierung erhalten.
        Board Id ist: {$board->board_id}
        Bitte verwenden Sie diese ID, um auf das Board zuzugreifen.
        EOT;

        $this->mail->Subject = "Leaderboard ID Anfrage";
        $this->sendEmail( $request, $body );
    }

    private function sendEmail( array $request, string $body ): void
    {
        $this->mail->clearAddresses();
        $this->mail->addAddress( $request["email"], $request["board_name"] );
        $this->mail->Body = $body;

        $this->mail->send();
    }
}
