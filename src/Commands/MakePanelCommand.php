<?php

namespace Oran\Admin\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakePanelCommand extends Command
{
    protected $signature = 'oran:panel
                            {name? : Panel défini dans config/oran.php (panelList)}
                            {--all : Générer tous les panels de la config}
                            {--force : Écraser les fichiers existants}';

    protected $description = 'Crée les contrôleurs et pages Vue d\'un panel défini dans config/oran.php';

    public function handle(): int
    {
        $panels = array_values(array_filter((array) config('oran.panelList', [])));

        if (empty($panels)) {
            $this->error("Aucun panel dans config('oran.panelList').");
            return self::FAILURE;
        }

        if ($this->option('all')) {
            $selected = $panels;
        } else {
            $name = $this->argument('name');

            if ($name === null) {
                $name = $this->choice('Quel panel veux-tu générer ?', $panels, 0);
            }

            if (! in_array($name, $panels, true)) {
                $this->error("Le panel « {$name} » n'existe pas dans panelList.");
                $this->line('Panels disponibles : ' . implode(', ', $panels));
                return self::FAILURE;
            }

            $selected = [$name];
        }

        foreach ($selected as $panel) {
            $this->generate($panel);
        }

        return self::SUCCESS;
    }

    protected function generate(string $panel): void
    {
        $Panel = Str::studly($panel);

        $this->newLine();
        $this->info("Panel : {$panel}");

        $controllers = app_path("Http/Controllers/Oran/{$Panel}/Dashboard");
        $pages       = resource_path("js/Pages/OranPages/{$Panel}/Dashboard");

        $files = [
            "{$controllers}/LoginController.php"     => $this->loginController(),
            "{$controllers}/DashboardController.php" => $this->dashboardController(),
            "{$pages}/Login.vue"                     => $this->loginVue(),
            "{$pages}/Dashboard.vue"                 => $this->dashboardVue(),
            "{$pages}/Navbar.vue"                    => $this->navbarVue(),
            "{$pages}/Sidebar.vue"                   => $this->sidebarVue(),
            "{$pages}/ListOfLinks.vue"               => $this->listOfLinks(),
        ];

        foreach ($files as $target => $template) {
            if (File::exists($target) && ! $this->option('force')) {
                $this->warn("Existe déjà : {$target} (--force pour écraser)");
                continue;
            }

            $content = str_replace(
                ['__PANEL_UPPER__', '__PANEL__', '__Panel__'],
                [Str::upper($panel), $panel, $Panel],
                $template
            );

            File::ensureDirectoryExists(dirname($target));
            File::put($target, $content);

            $this->line("  Créé : {$target}");
        }

        $this->info("  → /{$panel}/login");
    }

    /* ------------------------------------------------------------------
     |  Templates
     |  Placeholders : __PANEL__ (nom brut) | __Panel__ (StudlyCase) | __PANEL_UPPER__ (MAJUSCULES)
     * ------------------------------------------------------------------ */

    protected function loginController(): string
    {
        return <<<'PHP'
<?php
namespace App\Http\Controllers\Oran\__Panel__\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;

class LoginController extends Controller
{
    public $oranPanel = '__PANEL__';
    public $urlToRedirect = '/__PANEL__';
    public $urlValidation = '/__PANEL__/login/validate';

    public function __construct()
    {
        config(['inertia.ssr.enabled' => false]); // SSR desactivated
    }

    #[Post('__PANEL__/login/validate')]
    public function validate(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect($this->urlToRedirect);
        }

        return back()->withErrors([
            'email' => 'Wrong Credentials.',
        ])->onlyInput('email');
    }

    #[Get('__PANEL__/login')]
    public function index(Request $request)
    {
        if (Auth::check()) {
            return redirect($this->urlToRedirect);
        }

        return Inertia::render('OranPages/__Panel__/Dashboard/Login', [
            'oranPanel'     => $this->oranPanel,
            'company'       => config('oran.company'),
            'urlValidation' => $this->urlValidation,
        ]);
    }
}

PHP;
    }

    protected function dashboardController(): string
    {
        return <<<'PHP'
<?php
namespace App\Http\Controllers\Oran\__Panel__\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\RouteAttributes\Attributes\Get;

class DashboardController extends Controller
{
    public $panel = '__PANEL__';

    public function __construct()
    {
        config(['inertia.ssr.enabled' => false]);
    }

    #[Get('__PANEL__',middleware: ['oran.auth'])]
    public function index(Request $request)
    {
        return Inertia::render('OranPages/__Panel__/Dashboard/Dashboard', [
            'panel'  => $this->panel ,
            'chart1' => ['datas' => [mt_rand(1, 12), mt_rand(1, 12), mt_rand(1, 12)],
                         'labels' => ['Jan', 'Fev', 'Mars']],
            'chart2' => ['datas' => [mt_rand(1, 12), mt_rand(1, 12), mt_rand(1, 12)],
                         'labels' => ['Avril', 'Mai', 'Juin']],
            'chart3' => ['datas' => [mt_rand(1, 12), mt_rand(1, 12), mt_rand(1, 12)],
                         'labels' => ['Juillet', 'Aout', 'Septembre']],
            'widget1' => ['value' => mt_rand(1, 50), 'title' => 'Sales of month',      'icon' => 'lucide:trending-up', 'color' => 'red'],
            'widget2' => ['value' => mt_rand(1, 50), 'title' => 'Number of Visiteurs', 'icon' => 'lucide:trending-up', 'color' => 'red'],
            'widget3' => ['value' => mt_rand(1, 50), 'title' => 'Bests Products',      'icon' => 'lucide:trending-up', 'color' => 'red'],
            'widget4' => ['value' => mt_rand(1, 50), 'title' => 'Sales of month',      'icon' => 'lucide:trending-up', 'color' => 'red'],
            'widget5' => ['value' => mt_rand(1, 50), 'title' => 'Number of Visiteurs', 'icon' => 'lucide:trending-up', 'color' => 'red'],
            'widget6' => ['value' => mt_rand(1, 50), 'title' => 'Bests Products',      'icon' => 'lucide:trending-up', 'color' => 'red'],
        ]);
    }
}

PHP;
    }

    protected function loginVue(): string
    {
        return <<<'VUE'
<template>
  <div class="conteneur-global">
    <div class="carte-connexion">
      <h1 class="titre-panel">{{ props.oranPanel }}</h1>
      <h3 class="titre-entreprise">{{ props.company }}</h3>

      <form @submit.prevent="soumettre" autocomplete="off">
        <div class="groupe-champ">
          <label for="email">Email</label>
          <input
            v-model="form.email"
            type="email"
            id="email"
            :class="{ 'champ-erreur': form.errors.email }"
            required
            autofocus
          />
          <div v-if="form.errors.email" class="message-erreur">
            {{ form.errors.email }}
          </div>
        </div>

        <div class="groupe-champ">
          <label for="motdepasse">Password</label>
          <div class="champ-mot-de-passe">
            <input
              v-model="form.password"
              :type="afficherMotDePasse ? 'text' : 'password'"
              id="motdepasse"
              :class="{ 'champ-erreur': form.errors.password }"
              autocomplete="new-password"
              required
            />
            <button
              type="button"
              class="bouton-oeil"
              @click="basculerAffichageMotDePasse"
            >
              <span class="material-icons">
                {{ afficherMotDePasse ? 'visibility_off' : 'visibility' }}
              </span>
            </button>
          </div>
          <div v-if="form.errors.password" class="message-erreur">
            {{ form.errors.password }}
          </div>
        </div>

        <div class="case-memoire">
          <input
            v-model="form.remember"
            type="checkbox"
            id="se-souvenir"
          />
          <label for="se-souvenir">Remember me</label>
        </div>

        <div class="zone-bouton">
          <button type="submit" :disabled="form.processing">Login</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const props = defineProps({
  company: String,
  oranPanel: String,
  urlValidation: String,
})

const afficherMotDePasse = ref(false)

function basculerAffichageMotDePasse() {
  afficherMotDePasse.value = !afficherMotDePasse.value
}

function soumettre() {
  form.post(props.urlValidation)
}
</script>

<style>
/* Reset de base */
* {
  box-sizing: border-box;
}

html, body {
  margin: 0;
  padding: 0;
  height: 100%;
  width: 100%;
  background-color: #000;
}

/* Inertia wrapper */
#app {
  height: 100%;
  width: 100%;
}

/* Conteneur principal centré */
.conteneur-global {
  width: 100%;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  background-color: #000;
  color: white;
}

/* Boîte du formulaire */
.carte-connexion {
  width: 100%;
  max-width: 400px;
  background-color: #111;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
}
.titre-panel {
  font-size: 1.25rem;
  font-weight: 600;
  color: #bbb;
  text-align: center;
  text-transform: uppercase;
  letter-spacing: 1px;
}
/* Titre */
.titre-entreprise {
  font-size: 1.25rem;
  font-weight: 600;
  color: #3b82f6;
  text-align: center;
  margin-bottom: 1rem;
  letter-spacing: 1px;
}

/* Groupe champ */
.groupe-champ {
  margin-bottom: 1rem;
}

.groupe-champ label {
  display: block;
  margin-bottom: 0.5rem;
}

.groupe-champ input[type="email"],
.groupe-champ input[type="password"],
.groupe-champ input[type="text"] {
  width: 100%;
  height: 44px;
  padding: 0.5rem 1rem;
  background-color: #222;
  border: 1px solid #4b5563;
  color: #e5e7eb;
  border-radius: 2px;
  outline: none;
}

.groupe-champ input:focus {
  box-shadow: 0 0 0 2px white;
}

/* Conteneur pour le champ mot de passe avec icône */
.champ-mot-de-passe {
  position: relative;
  display: flex;
  align-items: center;
}

.champ-mot-de-passe input {
  padding-right: 3rem;
}

/* Bouton œil */
.bouton-oeil {
  position: absolute;
  right: 0.75rem;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #9ca3af;
  transition: color 0.2s ease;
}

.bouton-oeil:hover {
  color: #e5e7eb;
}

.bouton-oeil .material-icons {
  font-size: 20px;
}

/* Style champ en erreur */
.champ-erreur {
  border-color: #ef4444;
}

/* Message erreur */
.message-erreur {
  color: #ef4444;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

/* Case à cocher */
.case-memoire {
  display: flex;
  align-items: center;
  margin-bottom: 1.5rem;
}

.case-memoire input[type="checkbox"] {
  width: 16px;
  height: 16px;
  accent-color: #3b82f6;
  background-color: #374151;
  border: 1px solid #4b5563;
}

.case-memoire label {
  margin-left: 0.5rem;
  font-size: 0.875rem;
}

/* Bouton */
.zone-bouton {
  display: flex;
  justify-content: center;
}

.zone-bouton button {
  background-color: blue;
  color: white;
  font-weight: 600;
  padding: 0.5rem 1.5rem;
  border: none;
  border-radius: 2px;
  height: 44px;
  width: 140px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.zone-bouton button:hover {
  background-color: #2563eb;
}

.zone-bouton button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>

VUE;
    }

    protected function dashboardVue(): string
    {
        return <<<'VUE'
<template>
    <div class="min-[800px]:flex w-full" >
       <Sidebar/>
       <div class="min-h-[100vh] w-full overflow-x-auto  bg-white">
           <Navbar/>

            <div class="grid max-[600px]:grid-cols-1 bg-white
          max-[1000px]:grid-cols-2 grid-cols-3 p-[10px] pb-[10px] gap-[10px]">

          <Widget :Myprops=page.props.widget1  :NameWidget="'widget1'" />
          <Widget :Myprops=page.props.widget2  :NameWidget="'widget2'"  />
          <Widget :Myprops=page.props.widget3  :NameWidget="'widget3'"/>
              <ChartBar :Myprops=page.props.chart1 :Namechart="'chart1'" />
              <ChartLine :Myprops=page.props.chart3 :Namechart="'chart3'" />
              <ChartPolarArea :Myprops=page.props.chart2 :Namechart="'chart2'" />
          <Widget :Myprops=page.props.widget4  :NameWidget="'widget4'" />
          <Widget :Myprops=page.props.widget5  :NameWidget="'widget5'"  />
          <Widget :Myprops=page.props.widget6  :NameWidget="'widget6'"/>
          </div>

       </div>

    </div>
</template>

<script setup>
import Navbar from './Navbar.vue';
import Sidebar from './Sidebar.vue';
import { usePage } from '@inertiajs/vue3';
import Widget from '@/vendor/oran/Widgets/Widget.vue';
import ChartBar from '@/vendor/oran/Charts/ChartBar.vue';
import ChartPolarArea from '@/vendor/oran/Charts/ChartPolarArea.vue';
import ChartLine from '@/vendor/oran/Charts/ChartLine.vue';

const page = usePage()
</script>

<style lang="css" scoped>
body {
    background-color: white;
}
</style>

VUE;
    }

    protected function navbarVue(): string
    {
        return <<<'VUE'
<template>
   <NavbarContainer>
       <ListOfLinks />
   </NavbarContainer>
</template>

<script setup>
import NavbarContainer from '@/vendor/oran/Navigation/NavbarContainer.vue';
import ListOfLinks from './ListOfLinks.vue';

</script>

<style  scoped>

</style>

VUE;
    }

    protected function sidebarVue(): string
    {
        return <<<'VUE'
<template>
       <SidebarContainer>
           <ListOfLinks />
       </SidebarContainer>
</template>

<script setup>
import SidebarContainer from '@/vendor/oran/Navigation/SidebarContainer.vue';
import ListOfLinks from './ListOfLinks.vue';
</script>

<style scoped>

</style>

VUE;
    }

    protected function listOfLinks(): string
    {
        return <<<'VUE'
<template>
    <div>
        <TopLink :href="'/__PANEL__'" :label="'__Panel__'" />
    </div>
</template>

<script setup>
import TopLink from '@/vendor/oran/Navigation/TopLink.vue';
</script>

<style scoped>

</style>
VUE;
    }
}