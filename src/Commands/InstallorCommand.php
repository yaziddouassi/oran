<?php

namespace Oran\Admin\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallorCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'oran:install {--force : Écraser le middleware existant}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the package';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        ///////////////////////////////////////////////////////////////////////
        // INSTALLATION DU DOSSIER JS/VENDOR
        ///////////////////////////////////////////////////////////////////////

        $sourcePath = base_path('vendor/oran/admin/src/Fichiers/vendor');

        $directory = base_path('resources/js/vendor');

        // Vérifie si le dossier existe déjà
        if (!File::exists($directory)) {

            // Vérifie si le dossier source existe
            if (!File::exists($sourcePath)) {
                $this->error('Le dossier source est introuvable : ' . $sourcePath);
                return self::FAILURE;
            }

            // Copie le dossier uniquement s'il n'existe pas
            File::copyDirectory($sourcePath, $directory);

           

        } else {
            $this->warn('Folder resources/js/vendor already exist!');
        }

        // Vérifie que le dossier destination existe
        if (!File::exists($directory)) {
            $this->error('Impossible to create resources/js/vendor.');
            return self::FAILURE;
        }

        // Récupère tous les fichiers, y compris les sous-dossiers
        $files = File::allFiles($directory);

        foreach ($files as $file) {

            if ($file->getExtension() === 'txt') {

                // Nouveau nom avec extension .vue
                $newFileName = pathinfo($file->getFilename(), PATHINFO_FILENAME) . '.vue';

                // Nouveau chemin complet
                $newFilePath = $file->getPath() . '/' . $newFileName;

                // Renomme le fichier
                File::move($file->getPathname(), $newFilePath);
            }
        }

        ///////////////////////////////////////////////////////////////////////
        // INSTALLATION DU MIDDLEWARE ORANAUTH
        ///////////////////////////////////////////////////////////////////////

        $directory = app_path('Http/Middleware');

        $path = $directory . '/OranAuth.php';

        // Vérifie si le middleware existe déjà
        if (File::exists($path) && !$this->option('force')) {

            $this->error('Middleware OranAuth already exist!');

            return self::FAILURE;
        }

        // Crée le dossier Middleware s'il n'existe pas
        File::ensureDirectoryExists($directory);

        // Génère le middleware
        File::put($path, $this->stub());

        $this->info('Oran installed with success : ' . $path);

        ///////////////////////////////////////////////////////////////////////

        return self::SUCCESS;
    }

    /**
     * Contenu du middleware généré.
     */
    protected function stub(): string
    {
        return <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class OranAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            $panel = $request->segment(1); // admin, client, etc.

            return redirect()->to("/$panel/login");
        }

        return $next($request);
    }
}
PHP;
    }
}
