<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{

    public $arrayPgs = [
        ["name" => "Cloud Strife", "Description" => "E' un giovane guerriero dal fisico atletico e dallo sguardo freddo e determinato. Ha iconici capelli biondi appuntiti, occhi azzurri tendenti al verde brillante dovuti all’energia Mako e indossa generalmente un abito scuro da SOLDIER con una grande spalliera metallica su un lato. Porta quasi sempre con sé la gigantesca Buster Sword, una spada enorme diventata simbolo del personaggio.", "gameStory" => "Final Fantasy VII racconta la storia di Cloud Strife, un ex SOLDIER che si unisce al gruppo ecoterrorista Avalanche per combattere la potente Shinra Electric Power Company, colpevole di sfruttare l’energia vitale del pianeta. Durante il viaggio, Cloud e i suoi compagni scoprono una minaccia ancora più grande: Sephiroth, un guerriero leggendario deciso a distruggere il mondo per ottenere un potere divino. Tra colpi di scena, sacrifici e temi legati all’identità, all’amicizia e alla salvaguardia del pianeta, il gruppo affronta una battaglia decisiva per salvare Gaia.", "url" => "https://static.wikia.nocookie.net/finalfantasy/images/6/62/FFVIIR2_Cloud_Strife.png/revision/latest?cb=20231209001321&path-prefix=it","id"=> "1"],
        ["name" => "Squall Leonhart", "Description" => "E' il protagonista di Final Fantasy VIII. È uno studente del Garden di Balamb e membro dei SeeD, un’organizzazione mercenaria d’élite.

        All’inizio appare freddo, introverso e poco incline a fidarsi degli altri, ma nel corso della storia cresce molto dal punto di vista emotivo, imparando a collaborare e a creare legami. È noto per la sua arma caratteristica, la Gunblade (spada-pistola), e per il suo ruolo centrale nella lotta contro la strega Edea e le minacce che mettono in pericolo il mondo.", "gameStory" => "Final Fantasy VIII racconta la storia di Squall Leonhart, uno studente del Garden di Balamb che diventa membro dei SeeD, un gruppo di mercenari d’élite.

        In un mondo segnato da tensioni tra nazioni e dall’uso delle “Guardian Forces”, Squall e i suoi compagni vengono coinvolti in una guerra contro la strega Edea. Con il progredire della storia, si scopre che gli eventi sono legati a manipolazioni temporali e alla strega Ultimecia, proveniente dal futuro, che vuole comprimere il tempo stesso.

        Durante il viaggio, Squall e il suo gruppo affrontano battaglie, crescono come persone e stringono legami più profondi, in particolare con Rinoa Heartilly, che diventa centrale sia nella trama emotiva sia in quella principale. Il gioco combina quindi una storia di formazione personale con un conflitto che attraversa il tempo.", "url" => "https://static.wikia.nocookie.net/finalfantasy/images/3/38/Squallrender.png/revision/latest?cb=20130303110854&path-prefix=it","id"=> "2"],
        ["name" => "Gidan Tribal", "Description" => "E' il protagonista di Final Fantasy IX.

        È un ladro e membro della compagnia teatrale/brigantesca dei Tantalus, dal carattere allegro, spensierato e molto socievole. A differenza di altri protagonisti della serie, è più ottimista e aperto, e tende a sostenere gli altri con empatia.

        Nel corso della storia scopre le sue origini legate a un mistero più grande del suo mondo e diventa una figura chiave nella lotta contro la minaccia di Kuja e del destino di Gaia, affrontando temi come identità, appartenenza e il senso della vita.", "gameStory" => "Final Fantasy IX è ambientato nel mondo medievale-fantasy di Gaia e segue la storia di un rapimento che si trasforma rapidamente in un’avventura molto più grande.

        Il ladro Zidane Tribal, insieme alla compagnia teatrale Tantalus, inizialmente rapisce la principessa Garnet del regno di Alexandria. Tuttavia, Garnet fugge volontariamente perché sospetta che sua madre, la regina Brahne, stia agendo in modo sempre più aggressivo e misterioso.

         quel momento, Zidane, Garnet e altri compagni si uniscono per fermare una guerra che coinvolge potenti forze magiche e l’enigmatico Kuja, un antagonista legato a una minaccia ancora più profonda che riguarda il destino stesso del mondo.

        Nel viaggio emergono temi di identità, morte, amicizia e senso della vita, mentre il gruppo cresce e scopre verità sempre più importanti sul proprio passato e sul mondo di Gaia.", "url" => "https://static.wikia.nocookie.net/finalfantasy/images/d/d8/Gidan_Tribal.png/revision/latest/scale-to-width/360?cb=20160104143724&path-prefix=it","id"=> "3"],
        ["name" => "Tidus", "Description" => "E' il protagonista di Final Fantasy X.

        È un giovane e talentuoso giocatore di blitzball proveniente da Zanarkand, una città futuristica. Dopo un evento misterioso legato alla creatura chiamata Sin, viene trasportato nel mondo di Spira, dove si ritrova completamente fuori contesto.

        Nel corso dell’avventura accompagna Yuna nel suo pellegrinaggio per sconfiggere Sin, crescendo molto come persona e affrontando temi come perdita, destino e sacrificio.", "gameStory" => "Final Fantasy X è ambientato nel mondo di Spira, minacciato dalla creatura distruttrice chiamata Sin. La storia segue Tidus, un giovane giocatore di blitzball proveniente da Zanarkand, che viene improvvisamente trasportato in questo mondo dopo un attacco di Sin.

        A Spira incontra Yuna, una convocatrice (summoner) che intraprende un pellegrinaggio per ottenere l’Eone Supremo e sconfiggere Sin. Tidus si unisce a lei e al suo gruppo di guardiani, scoprendo gradualmente che la verità su Zanarkand, Sin e il ciclo di distruzione è molto più complessa di quanto sembri.

        Durante il viaggio emergono i segreti dei “maestri” di Spira e della religione di Yevon, che mantiene il ciclo di sacrifici e rinascite di Sin. Alla fine, il gruppo decide di spezzare definitivamente questo ciclo, affrontando Yu Yevon e liberando Spira dalla sua eterna condanna.

        La conclusione segna la fine di Sin e del sistema che lo sostiene, ma anche il destino personale di Tidus, legato proprio alla natura di quel mondo.", "url" => "https://static.wikia.nocookie.net/finalfantasy/images/2/20/FFX_Tidus_Art_Render.png/revision/latest/scale-to-width/360?cb=20240828002225","id"=> "4"],
    ];

    

    public function homepage()
    {
        return view('homepage');
    }
    public function servizi()
    {
        return view('servizi');
    }
    public function chiSiamo()
    {
        return view('chisiamo',["arrayPgs"=>$this->arrayPgs]);
    }

    public function aboutMe($id){
        foreach($this->arrayPgs as $pg){
            if($id ==$pg["id"]){
                
                return view("aboutme",["pg" => $pg]);
            }
        }
    }
}
