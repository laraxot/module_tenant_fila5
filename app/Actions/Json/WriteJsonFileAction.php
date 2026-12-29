<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions\Json;

use Illuminate\Support\Facades\File;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scrive il file dati di un modello su JSON in un colpo solo: con `put()` una lettura contemporanea trovava il file a
 * meta' ("Syntax error", #1315). La sostituzione crea un file accanto: se la cartella non e' scrivibile si torna a `put()`.
 */
final class WriteJsonFileAction
{
    use QueueableAction;

    public function execute(string $path, string $content): void
    {
        if (is_writable(dirname($path))) {
            File::replace($path, $content, 0o664);

            return;
        }

        File::put($path, $content);
    }
}
