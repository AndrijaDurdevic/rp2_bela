<?php
require_once __DIR__ . "/karta.class.php";

//ova klasa predstavlja neki niz karata
class Karte implements JsonSerializable
{

    protected $karte; //Karta[32] neka permutacija

    //fje:
    //omogucit dodavanje na vrh(push)

    function __construct($karte){
        $this->karte = [];
        foreach($karte as $karta){
            $this->karte.array_push($karta);
        }
    }
    function __set($prop, $val) {
        if(property_exists($this, $prop)) $this -> $prop = $val;
    }
    public function __get( $property ) {
        
        if( property_exists( $this, $property ) )
        return $this->$property;
    }
    function getKarte(){
        return $this->karte;
    }

    static function shuffleCards($karte) {
        $brKarata = count($karte);
    
        for ($i = $brKarata - 1; $i >= 1; $i--) {
            $j = rand(0, $i);
            // Swap the cards at positions $i and $j
            $temp = $karte[$i];
            $karte[$i] = $karte[$j];
            $karte[$j] = $temp;
        }
    
        return $karte;
    }
    

    //poslozi karte u ruci
    static function sortCardsInHand($karte, $adut) {
        $groupedKarte = [];
        $poslozeneKarte = [];
    
        //grupiraj po boji
        foreach ($karte as $karta) {
            $boja = $karta->getBoja();
            if (!isset($groupedKarte[$boja])) {
                $groupedKarte[$boja] = [];
            }
            $groupedKarte[$boja][] = $karta;
        }
    
        $boje = ['t', 'k', 'h', 'p']; // Possible values for boja attribute
        
        //prvo istakni i poslozi adut(mozda bi trebalo prvo ostale karte i tek onda adut)
        foreach ($boje as $boja) {
            if ($adut !== '-' && $boja === $adut && isset($groupedKarte[$boja])) {
                usort($groupedKarte[$boja], function ($a, $b) {
                    return $a->vrijednost - $b->vrijednost;
                });
                $poslozeneKarte = array_merge($poslozeneKarte, $groupedKarte[$boja]);
            }
        }
    
        //onda prodi po ostalim bojama, dodaj ih i poslozi
        foreach ($boje as $boja) {
            if ($boja !== $adut && isset($groupedKarte[$boja])) {
                usort($groupedKarte[$boja], function ($a, $b) {
                    return $a->getVrijednost() - $b->getVrijednost();
                });
                $poslozeneKarte = array_merge($poslozeneKarte, $groupedKarte[$boja]);
            }
        }
    
        return $poslozeneKarte;
    }
    
    //poslozi karte u nakon biranja aduta
    public static function resortCardsInHand($karte, $adut) {
        $groupedKarte = [];
        $poslozeneKarte = [];
    
        //grupiraj po boji
        foreach ($karte as $karta) {
            $boja = $karta['boja'];
            if (!isset($groupedKarte[$boja])) {
                $groupedKarte[$boja] = [];
            }
            $groupedKarte[$boja][] = $karta;
        }
    
        $boje = ['t', 'k', 'h', 'p']; // Possible values for boja attribute
        
        //prvo istakni i poslozi adut(mozda bi trebalo prvo ostale karte i tek onda adut)
        foreach ($boje as $boja) {
            if ($adut != '-' && $boja == $adut && isset($groupedKarte[$boja])) {
                usort($groupedKarte[$boja], function ($a, $b) {
                    return $a['vrijednost'] - $b['vrijednost'];
                });
                $poslozeneKarte = array_merge($poslozeneKarte, $groupedKarte[$boja]);
            }
        }
    
        //onda prodi po ostalim bojama, dodaj ih i poslozi
        foreach ($boje as $boja) {
            if ($boja != $adut && isset($groupedKarte[$boja])) {
                usort($groupedKarte[$boja], function ($a, $b) {
                    return $a['vrijednost'] - $b['vrijednost'];
                });
                $poslozeneKarte = array_merge($poslozeneKarte, $groupedKarte[$boja]);
            }
        }
    
        return $poslozeneKarte;
    }

    public static function findStrongestCard($karte_na_stolu, $adut, $na_zvanju) {

        //decko u adutu?
        $index = 0;
        foreach($karte_na_stolu as $karta){
            if($karta == null){
                $index++;
                continue;
            }
            if($karta['boja'] == $adut && $karta['vrijednost'] == 4){
                return $index;
            }
            $index++;
        }
        //deva u adutu?
        $index = 0;
        foreach($karte_na_stolu as $karta){
            if($karta == null){
                $index++;
                continue;
            }
            if($karta['boja'] == $adut && $karta['vrijednost'] == 2){
                return $index;
            }
            $index++;
        }

        //proci po svim kartama
        $noseca_boja = '-';
        $najjaca_karta_index = $na_zvanju;
        $najjaca_karta_snaga = -1;
        //petlja samo za saznat boju na dnu
        $index = 0;
        foreach($karte_na_stolu as $karta){
            if($karta == null){
                $index = ($index + 1) % 4;
                continue;
            }
            if($index == $na_zvanju){
                $noseca_boja = $karta['boja'];
                break;
            }
            $index = ($index + 1) % 4;
        }
        //trazimo najjacu kartu
        $index = 0;
        foreach($karte_na_stolu as $karta){
            if($karta == null){
                $index = ($index + 1) % 4;
                continue;
            }
            //nasli smo prvi adut
            if($adut != $noseca_boja && $adut == $karta['boja']){
                $noseca_boja = $adut;
                //bilokoj adut je sad najjaci
                $najjaca_karta_snaga = -1;
            }
            //moramo desetku posebno tretirati

            if($noseca_boja == $karta['boja']){
                if($karta['vrijednost'] == 3){
                    if($noseca_boja == $karta['boja'] && $najjaca_karta_snaga < 7){
                        $najjaca_karta_snaga = $karta['vrijednost'];
                        $najjaca_karta_index = $index;
                    }
                }
                else if($najjaca_karta_snaga == 3){
                    if($noseca_boja == $karta['boja'] && 6 < $karta['vrijednost']){
                        $najjaca_karta_snaga = $karta['vrijednost'];
                        $najjaca_karta_index = $index;
                    }
                }
                else if($najjaca_karta_snaga < $karta['vrijednost']){
                    $najjaca_karta_snaga = $karta['vrijednost'];
                    $najjaca_karta_index = $index;
                }
            }
            $index = ($index + 1) % 4;
        }
        return $najjaca_karta_index;
    }

    //drugacije jer ima null vrijednosti
    public static function findStrongestCardOnTable($karte_na_stolu, $adut, $na_zvanju, $na_potezu) {
        //decko u adutu?
        for($i = $na_zvanju; $i != $na_potezu; $i = ($i + 1) % 4){
            $karta = $karte_na_stolu[$i];
            if($karta == null){
                continue;
            }
            if($karta['boja'] == $adut && $karta['vrijednost'] == 4){
                return $i;
            }
        }
        //deva u adutu?
        for($i = $na_zvanju; $i != $na_potezu; $i = ($i + 1) % 4){
            $karta = $karte_na_stolu[$i];
            if($karta == null){
                continue;
            }
            if($karta['boja'] == $adut && $karta['vrijednost'] == 2){
                return $i;
            }
        }
        //TODO ova funkcija treba do kraja bit sredena
        return ($na_zvanju + 3) % 4;
        //proci po svim kartama
        $noseca_boja = '-';
        $najjaca_karta_index = $na_zvanju;
        $najjaca_karta_snaga = -1;
        //petlja samo za saznat boju na dnu
        for($i = $na_zvanju; $i != $na_potezu; $i = ($i + 1) % 4){
            $karta = $karte_na_stolu[$i];
            if($karta == null){
                continue;
            }
            if($i == $na_zvanju){
                $noseca_boja = $karta['boja'];
                break;
            }
        }
        //trazimo najjacu kartu
        for($i = $na_zvanju; $i != $na_potezu; $i = ($i + 1) % 4){
            $karta = $karte_na_stolu[$i];
            if($karta == null){
                continue;
            }
            //nasli smo prvi adut
            if($adut != $noseca_boja && $adut == $karta['boja']){
                $noseca_boja = $adut;
                //bilokoj adut je sad najjaci
                $najjaca_karta_snaga = -1;
            }
            //moramo desetku posebno tretirati
            if($noseca_boja == $karta['boja']){
                if($karta['vrijednost'] == 3){
                    if($noseca_boja == $karta['boja'] && $najjaca_karta_snaga < 7){
                        $najjaca_karta_snaga = $karta['vrijednost'];
                        $najjaca_karta_index = $i;
                    }
                }
                else if($najjaca_karta_snaga == 3){
                    if($noseca_boja == $karta['boja'] && 6 < $karta['vrijednost']){
                        $najjaca_karta_snaga = $karta['vrijednost'];
                        $najjaca_karta_index = $i;
                    }
                }
                else if($najjaca_karta_snaga < $karta['vrijednost']){
                    $najjaca_karta_snaga = $karta['vrijednost'];
                    $najjaca_karta_index = $i;
                }
            }
        }
        return $najjaca_karta_index;
    }
    //funkcija za trazenje dozvoljenih karata
    //funkcija za trazenje jacih karata od zadane karte
    //dobimo karte(od nekog igraca u ruci), druge karte(na stolu)
    //vraca array s dozvoljenim indeksima()
    public static function isLegalCard($karte_u_ruci, $karte_na_stolu, $adut, $na_zvanju, $na_potezu){
        $noseca_boja = '-';
        //petlja samo za saznat nosecu boju
        $index = 0;
        foreach($karte_na_stolu as $karta){
            if($index == $na_zvanju){
                $noseca_boja = $karta['boja'];
                break;
            }
            $index = ($index + 1) % 4;
        }

        //treba nam najjaca karta iz danih karata
        $najjaca_karta_na_stolu = Karte::findStrongestCardOnTable($karte_na_stolu, $adut, $na_zvanju, $na_potezu);

        //sad kad ovo imamo je jasno da nam ne treba gornja logika nego mozemo samo konstantno pristupit boji tog elementa
        $noseca_karta_boja = $karte_na_stolu[$najjaca_karta_na_stolu]['boja'];
        $noseca_karta_vrijednost = $karte_na_stolu[$najjaca_karta_na_stolu]['vrijednost'];

        //sada biramo karte iz ruke koje smijemo baciti(indexe)
        $legal_move = [];

        // //dva slucaja
        // if($noseca_boja != $adut && $noseca_karta_boja == $adut){
        //     //treba komentirat slucaj kada prva karta nije adut, ali je bacen adut
        //     //tada se moze baciti bilo koja karta u donjoj boji a ako nema onda se baca jaci ili bilokoj adut
        //     //bilokoja karta u boji
        //     $index = 0;
        //     foreach($karte_u_ruci as $karta){
        //         if($karta['boja'] == $noseca_boja){
        //             $legal_move[] = $index;
        //         }
        //     $index++;
        //     }
        //     //jaci adut
        //     if(count($legal_move) == 0){
        //         $index = 0;
        //         foreach($karte_u_ruci as $karta){
        //             if($karta['boja'] == $adut){
        //                 //TODO dodaj logiku za 10, i adut
        //                 if($karta['vrijednost'] > $noseca_karta_vrijednost){
        //                     $legal_move[] = $index;
        //                 }
        //             }
        //         $index++;
        //         }
        //     }
        //     //bilokoj adut
        //     if(count($legal_move) == 0){
        //         $index = 0;
        //         foreach($karte_u_ruci as $karta){
        //             if($karta['boja'] == $adut){
        //                 $legal_move[] = $index;
        //             }
        //         $index++;
        //         }
        //     }
        //     //bilokoja karta
        //     if(count($legal_move) == 0){
        //         for($i = 0; $i < count($karte_u_ruci); $i++){
        //             $legal_move[] = $i;
        //         }
        //     }
        // }
        // else{
        //     //prvi krug biramo samo jace karte
        //     $index = 0;
        //     foreach($karte_u_ruci as $karta){
        //         if($karta['boja'] == $noseca_boja){
        //             //TODO dodaj logiku za 10, i adut
        //             if($karta['vrijednost'] > $noseca_karta_vrijednost){
        //                 $legal_move[] = $index;
        //             }
        //         }
        //     $index++;
        //     }
        //     //ako je prazno znaci nema jacih, moze bilo koja u toj boji
        //     if(count($legal_move) == 0){
        //         $index = 0;
        //         foreach($karte_u_ruci as $karta){
        //             if($karta['boja'] == $noseca_boja){
        //                 $legal_move[] = $index;
        //             }
        //         $index++;
        //         }
        //     }
        //     //ako je idalje prazno znaci da nema te boje, sad granat prema tome je li ta boja adut ili ne
        //     //noseca_boja nije adut znaci moze bilo koji adut
        //     if(count($legal_move) == 0 && $noseca_boja != $adut){
        //         $index = 0;
        //         foreach($karte_u_ruci as $karta){
        //             if($karta['boja'] == $adut){
        //                 $legal_move[] = $index;
        //             }
        //         $index++;
        //         }
        //     }
        //     //idalje prazno znaci moze bilokoja karta
        //     if(count($legal_move) == 0){
        //         for($i = 0; $i < count($karte_u_ruci); $i++){
        //             $legal_move[] = $i;
        //         }
        //     }
        // }
        return $legal_move;
    }

    public static function countCards($karte_na_stolu, $adut) {
        $count = 0;
        foreach ($karte_na_stolu as $karta) {
            switch ($karta['vrijednost']){
                case 0:
                    break;
                case 1:
                    break;
                case 2:
                    if($karta['boja'] == $adut) $count += 14;
                    break;
                case 3:
                    $count += 10;
                    break;
                case 4:
                    if($karta['boja'] == $adut) $count += 20;
                    else $count += 2;
                    break;
                case 5:
                    $count += 3;
                    break;
                case 6:
                    $count += 4;
                    break;
                case 7:
                    $count += 11;
                    break;
            }
        }
        return $count;
    }

    //vjvr nece trebati:
    static function promjesaj($karte) {
        // $brKarata = count($karte); //zapravo uvijek mjesamo cijeli spil znaci = 32
        // $brParticija = rand(10, 15);
        
        // // Generate random unique edges
        // $granice = [];
        // while (count($granice) < $brParticija) {
        //     $granica = rand(0, $brKarata);
        //     if (!in_array($granica, $granice)) {
        //         $granice[] = $granica;
        //     }
        // }
        // sort($granice);
        
        // // Partition the array based on the edges
        // $particije = [];
        // $pocetak = 0;
        // foreach ($granice as $granica) {
        //     $particije[] = array_slice($karte, $pocetak, $granica - $pocetak);
        //     $pocetak = $granica;
        // }
        // $particije[] = array_slice($karte, $pocetak);
        
        // // Randomly permute the partitions
        // shuffle($particije);
        
        // // Flatten the partitions back into a single array
        // $promjesaneKarte = array_merge(...$particije);
        
        // return $promjesaneKarte;
    }
    
    public function jsonSerialize() {

        $vars = get_object_vars($this);
        return $vars;
    }
}

?>