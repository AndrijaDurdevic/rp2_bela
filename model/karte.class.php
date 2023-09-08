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

    public static function findFirstColor ($karte_na_stolu, $na_potezu) {
        $br_minusa = 0;
        foreach ($karte_na_stolu as $karta){
            if ($karta == '-'){
                $br_minusa++;
            }
        }
        if ($br_minusa == 4){
            $noseca_boja_index = $na_potezu;
        }
        if ($br_minusa == 3){
            $noseca_boja_index = ($na_potezu + 3) % 4;
        }
        if ($br_minusa == 2){
            $noseca_boja_index = ($na_potezu + 2) % 4;
        }
        if ($br_minusa == 1){
            $noseca_boja_index = ($na_potezu + 1) % 4;
        }
        return $karte_na_stolu[$noseca_boja_index];
    }

    public static function findStrongestCard($karte_na_stolu, $adut, $na_potezu) {

        $index = $na_potezu;
        //proci po svim kartama
        $noseca_boja = '-';
        $najjaca_karta_index = $na_potezu;
        $najjaca_karta_snaga = 6;

        foreach($karte_na_stolu as $karta){
            if($najjaca_karta_snaga < $karta['vrijednost']){
                return $index;
                // $najjaca_karta_snaga = $karta['vrijednost'];
                // $najjaca_karta_index = $index;
            }
            if($noseca_boja == '-') $noseca_boja = $karta['boja'];
            if($karta['boja'] == $noseca_boja){
                if($najjaca_karta_snaga < $karta['vrijednost']){
                    $najjaca_karta_snaga = $karta['vrijednost'];
                    $najjaca_karta_index = $index;
                }
            }
            $index = ($index + 1) % 4;
        }
        return $index;




        // $groupedKarte = [];    
        // //grupiraj po boji
        // foreach ($karte_na_stolu as $karta) {
        //     $boja = $karta['boja'];
        //     if (!isset($groupedKarte[$boja])) {
        //         $groupedKarte[$boja] = [];
        //     }
        //     $groupedKarte[$boja][] = $karta;
        // }
    
        // $boje = ['t', 'k', 'h', 'p']; // Possible values for boja attribute
        
        // //prvo istakni i poslozi adut(mozda bi trebalo prvo ostale karte i tek onda adut)
        // foreach ($boje as $boja) {
        //     if ($boja == $adut && isset($groupedKarte[$boja])) {
        //         usort($groupedKarte[$boja], function ($a, $b) {
        //             return $a['vrijednost'] - $b['vrijednost'];
        //         });
        //         //najjaca karta je na indeksu 0
        //         // usort($groupedKarte[$boja], function ($a, $b) {
        //         //     // if($b['vrijednost'] == 3){
        //         //     //     if($a['vrijednost'] != 7){
        //         //     //         return -1;
        //         //     //     }
        //         //     //     else return 1;
        //         //     // }
        //         //     // if($a['vrijednost'] == 3){
        //         //     //     if($b['vrijednost'] != 7){
        //         //     //         return -1;
        //         //     //     }
        //         //     //     else return 1;
        //         //     // }
        //         //     return $b['vrijednost'] - $a['vrijednost'];
        //         // });
        //     }
        // }
        // // $html = '<table style="left: 1100px; top: 100px">';
        // // foreach($groupedKarte as $boja){
        // //     $html .= "<tr>";
        // //     foreach($boja as $karta){
        // //         $html .= "<tr><td>\"karta:\"</td><td>" . $karta['slika'] . "</td></tr>";
        // //     }
        // //     $html .= "</tr>";
        // // }
        // // $html .= "</table>";

        // // echo $html;
        // // //TODO: display these values !
        // // $html = '<table style="left: 1100px; top: 100px">';
        // // foreach($groupedKarte as $boja){
        // //     $html .= "<tr>";
        // //     foreach($boja as $karta){
        // //         $html .= "<td>'karta:'</td><td>" . $karta['slika'] . "</td>";
        // //     }
        // //     $html .= "</tr>";
        // // }
        // // $html .= "</table>";
        // // echo $html;
        // //ako ima aduta nadi najjaci i vrati indeks na kojem se nalazi
        // // if(isset($groupedKarte[$adut])){
        // //     //provjeri jel ima decka(vrijednost 4), ako ne provjeri ima li devetke(vrijednost 2)
        // //     foreach ($groupedKarte[$adut] as $karta) {
        // //         if($karta['vrijednost'] == 4){
        // //             //nasli smo kartu
        // //             for($i = 0; $i < 4; $i++){
        // //                 if($karte_na_stolu[$i]['slika'] == $karta['slika']){
        // //                     return $i;
        // //                 }
        // //             }
        // //         }
        // //     }
        // //     foreach ($groupedKarte[$adut] as $karta) {
        // //         if($karta['vrijednost'] == 2){
        // //             //nasli smo kartu
        // //             for($i = 0; $i < 4; $i++){
        // //                 if($karte_na_stolu[$i]['slika'] == $karta['slika']){
        // //                     return $i;
        // //                 }
        // //             }
        // //         }
        // //     }   
        // //     //nema ni decka ni devetke 
        // //     for($i = 0; $i < 4; $i++){
        // //         if($karte_na_stolu[$i]['slika'] == $groupedKarte[$adut][0]['slika']){
        // //             return $i;
        // //         }
        // //     }        
        // // }
        // // else{
        //     //trazena karta je prva poredana u toj boji
        //     foreach($karte_na_stolu as $karta){
        //         //mozda se drugacije pristupa nultom elementu, vjvr ne
        //         //if($karte_na_stolu[$i]['slika'] == (current($groupedKarte[$karte_na_stolu[$na_potezu]['boja']]))['slika']){
        //         if($karta['slika'] == $groupedKarte[$karta['boja']][0]['slika']){
        //             return $na_potezu;
        //         }
        //         $na_potezu = ($na_potezu + 1) % 4;
        //     }
        // // }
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