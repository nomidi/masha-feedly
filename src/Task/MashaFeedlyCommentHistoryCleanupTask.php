<?php

namespace KW\MashaFeedly\Task;

use KW\MashaFeedly\Model\MashaFeedlyEntryHistory;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;

/** Leert einmalig Kommentartexte, die ältere Versionen zusätzlich im Verlauf gespeichert haben. */
class MashaFeedlyCommentHistoryCleanupTask extends BuildTask
{
    protected static string $commandName = 'MashaFeedlyCommentHistoryCleanupTask';
    protected string $title = 'Masha:Feedly – Kommentartexte im Verlauf leeren';
    protected static string $description = 'Zählt alte Kommentartexte im Verlauf. Löscht sie nur mit --apply. Kommentare, Personen und Zeitpunkte bleiben erhalten.';

    /** Unwiderrufliche Bereinigung bleibt ein bewusster Befehl des Betreibers. */
    public static function canRunInBrowser(): bool { return false; }

    public function getOptions(): array
    {
        return [new InputOption('apply', null, InputOption::VALUE_NONE, 'Texte endgültig leeren')];
    }

    /** Zeigt ohne --apply ausschließlich die Anzahl betroffener Verlaufseinträge. */
    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $count = MashaFeedlyEntryHistory::countStoredCommentTexts();
        if (!$input->getOption('apply')) {
            $output->writeln(sprintf('Vorschau: %d Verlaufseinträge enthalten Kommentartexte. Mit --apply endgültig leeren.', $count));
            return Command::SUCCESS;
        }
        MashaFeedlyEntryHistory::clearCommentTexts();
        $output->writeln(sprintf('%d Verlaufseinträge bereinigt.', $count));
        return Command::SUCCESS;
    }
}
