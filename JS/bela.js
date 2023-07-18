let cardsAtStart = [
    'images/ah.jpg', 'images/at.jpg', 'images/ak.jpg', 'images/ap.jpg',
    'images/kh.jpg', 'images/kt.jpg', 'images/kk.jpg', 'images/kp.jpg',
    'images/bh.jpg', 'images/bt.jpg', 'images/bk.jpg', 'images/bp.jpg',
    'images/jh.jpg', 'images/jt.jpg', 'images/jk.jpg', 'images/jp.jpg',
    'images/xh.jpg', 'images/xt.jpg', 'images/xk.jpg', 'images/xp.jpg',
    'images/9h.jpg', 'images/9t.jpg', 'images/9k.jpg', 'images/9p.jpg',
    'images/8h.jpg', 'images/8t.jpg', 'images/8k.jpg', 'images/8p.jpg',
    'images/7h.jpg', 'images/7t.jpg', 'images/7k.jpg', 'images/7p.jpg'];

//player hands iz baze
//nikad ne primamo tude karte nego samo svoje i one na stolu
let your = [];
let enemy1 = [];
let ally = [];
let enemy2 = [];
let pickedAdut = false;

//sve se moze nac u bazi i azurirat prikladno(potrebna i nulinicijalizacija jer se prvi kruag na_redu koristi za biranje aduta)
let pointsWe = 0;
let pointsThey = 0;
let dealer = 1;
//dealer+1
let currentOnTurn = 2;
let adut = 'none';

let adutOptions = ['images/herc.png', 'images/karo.png', 'images/pik.png', 'images/tref.png', 'images/pass.png'];
let adutOptionsMus = ['images/herc.png', 'images/karo.png', 'images/pik.png', 'images/tref.png'];


let roundOver = false;

//vjvr bi bilo korisno cuvat poziciju u ovom (pa se moze usporedivat u tablici s na_redu)
let yourTurn = true;

//ne treba mislim nego samo posaljemo ajax zahtjev da se karta baci
let cardTrown = false;

let currentTurn = 9;

//slicno samo pozicija igraca na stolu ne mora bit 1 i mora se kontaktirat server
function isYourTurn(currentOnTurn) {
    if (currentOnTurn == 1) {
        yourTurn = true;
    }
}

// //ovo nije tu nego unutar klase Karte
// function shuffleDeck(array) {
//     for (let i = array.length - 1; i > 0; i--) {
//         const j = Math.floor(Math.random() * (i + 1));
//         [array[i], array[j]] = [array[j], array[i]];
//     }
//     return array;
// }


// //analogon ovom je valjda dohvati vlastite karte s baze
// //ovdje se dodjeljuju karte igracima
// function dealCards(cards) {
//     for (let i = 0; i < 6; i++) {
//         your.push(cards[0]);
//         cards.shift();
//     }
//     for (let i = 6; i < 12; i++) {
//         enemy1.push(cards[0]);
//         cards.shift();
//     }
//     for (let i = 12; i < 18; i++) {
//         ally.push(cards[0]);
//         cards.shift();
//     }
//     for (let i = 18; i < 24; i++) {
//         enemy2.push(cards[0]);
//         cards.shift();
//     }
// }

//tu je vecina


//nema toga ipak
//u ovoj funkciji ce bit ono s desnim klikom na karte u fazi zvanja i za zvanje bele
function selectCalls() {
    let you = document.getElementById("your-hand");
}


//ova funkcija ce prikazazi sliku aduta na ploci kada je odabran
function displayAdut(adut) {
    let image = document.createElement("img");
    image.style.width = "50px";
    image.style.height = "50px";
    image.src = adut;
    document.getElementById("table").appendChild(image);
}


//kada se odabere adut onda se prikaze i talon
function deal2Cards(cards) {
    for (let i = 24; i < 26; i++) {
        your.push(cards[0]);
        cards.shift();
    }
    for (let i = 26; i < 28; i++) {
        enemy1.push(cards[0]);
        cards.shift();
    }
    for (let i = 28; i < 30; i++) {
        ally.push(cards[0]);
        cards.shift();
    }
    for (let i = 30; i < 32; i++) {
        enemy2.push(cards[0]);
        cards.shift();
    }
}

//ova funkcija je jedno bacanje u rundi
function oneTurn(cards) {
    //odabran je adut ali igra jos nije pocela
    if (adut !== "none" && currentTurn === 9) {
        deal2Cards(cards);
        //nije odabran adut
    }
    if (adut === "none" && currentTurn === 9) {
        pickAdut();
    }
    //odabran je adut i ti si na potezu
    if (adut !== "none" && currentTurn !== 9) {

    }
}

//ovo bi trebala bit animacija bacanja


// function istakniAdut(cards) {
//     let adutCards = [];
//     let otherCards = [];

//     // Separate cards with the adut attribute from other cards
//     for (let i = 0; i < cards.length; i++) {
//       if (cards[i].adut === adut) {
//         adutCards.push(cards[i]);
//       } else {
//         otherCards.push(cards[i]);
//       }
//     }

//     // Concatenate the two arrays to preserve the order
//     let updatedCards = otherCards.concat(adutCards);

//     return updatedCards;
//   }


var faza;
var dupla;
var max_bodova;
var max_pobjeda;
var na_potezu;
var mjesa;
var imena_igraca = [];
var rezultat_igre = [];
var rezultat_partije = [];
var rezultat_djeljenja = [];
var karte_stol = [];
var karte_igrac = [];
var zvanja;
var index_igraca;
var username;


//analogon ovom je valjda dohvati vlastite karte s baze
//ovdje se dodjeljuju karte igracima
//OBAVLJA SE U INIT
// function podijeli_karte(cards) {
//     karte_igrac = cards;
// }

function prikaziKarteNaStolu() {
    sredinaStola = document.getElementById('karte-na-stolu');
    for (let i = 0; i < karte_stol.length; i++) {
        if (karte_stol[i] === null) continue;
        else {
            let img = document.createElement('img');
            img.src = "images/" + karte_stol[i]['slika'];
            img.style.transform = 'scale(0.8)';
            sredinaStola.appendChild(img);
        }
    }
}

function pickKarta() {
    const ruka = document.getElementById("your-hand");
    const karte = ruka.children;
    let raspon = 10 * karte.length;
    raspon /= 2;

    for (let i = 0; i < karte.length; i++) {
        karte[i].removeEventListener("click", function () {
            if (1) {
                karte_stol.push(karte[i]);
                prikaziKarteNaStolu();
                ruka.removeChild(karte[i]);
            }
        });
        karte[i].addEventListener("mouseover", function () {
            karte[i].style.transform = "scale(1.2)";
            karte[i].style.border = "2px solid yellow";
            karte[i].style.transition = "transform 0.3s ease";
            karte[i].style.zIndex = 3;
        })
        karte[i].addEventListener("mouseout", function () {
            // Remove zoom effect on hover
            karte[i].style.transform = "scale(1)";
            karte[i].style.border = "none";
            karte[i].style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
            karte[i].style.margin = `${-Math.abs(raspon - i * 10)}px`;
            karte[i].style.zIndex = 2;

        });
        karte[i].addEventListener("click", function () {
            // !!!!
            document.getElementById("").removeChild(container);
            document.getElementById("table").removeChild(text);
            //ajax poziv za azuriranje baze
            bacenaKarta(i).then(function () {
                init().then(function () {
                    prikaziKarteNaStolu();
                    odigraj_dijeljenje();
                }).catch(function (error) {
                    console.error(error);
                });
            }).catch(function (error) {
                console.error(error);
            });
            // img.style.transform = `translate(
            // ${table.clientWidth/2 + Math.random()*10}px,
            // ${table.clientWidth/2 + Math.random()*10}px) rotate(
            // ${Math.random()*10 - 5}deg)`
        })

    }
}

function prikaziKarte() {

    //mora se dohvatit stanje u ruci i sa stola i tako konstruirat koliko karata imaju ostali igraci
    //tj ako je bacena karta od igraca i nekom nije taj ima jednu kartu vise, suprotno jednu kartu manje itd
    //uzme elemente iz bela.html preko id
    let igrac = document.getElementById("your-hand");
    let desno = document.getElementById("opponent1");
    let gore = document.getElementById("ally-hand");
    let lijevo = document.getElementById("opponent2");

    //remove all cards from display
    igrac.innerHTML = "";
    desno.innerHTML = "";
    gore.innerHTML = "";
    lijevo.innerHTML = "";

    for (let i = 0; i < karte_igrac.length; i++) {
        let img = document.createElement("img");
        img.src = "images/" + karte_igrac[i]['slika'];
        let raspon = 10 * karte_igrac.length;
        raspon /= 2;
        img.id = "images/" + karte_igrac[i]['slika'];
        img.style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
        img.style.margin = `${-Math.abs(raspon - i * 10)}px`;
        img.style.zIndex = 2;
        igrac.appendChild(img);
    }

    let duljina_lijevo;
    let duljina_desno;
    let duljina_gore;
    //odredivanje broja karata u tudim rukama prema svojim i onima na stolu
    if (karte_stol[index_igraca] != null) {
        if (karte_stol[(index_igraca + 1) % 4] != null) duljina_desno = karte_igrac.length;
        else duljina_desno = karte_igrac.length + 1;

        if (karte_stol[(index_igraca + 2) % 4] != null) duljina_gore = karte_igrac.length;
        else duljina_gore = karte_igrac.length + 1;

        if (karte_stol[(index_igraca + 3) % 4] != null) duljina_gore = karte_igrac.length;
        else duljina_lijevo = karte_igrac.length + 1;
    } else {
        if (karte_stol[(index_igraca + 1) % 4] != null) duljina_desno = karte_igrac.length - 1;
        else duljina_desno = karte_igrac.length;

        if (karte_stol[(index_igraca + 2) % 4] != null) duljina_gore = karte_igrac.length - 1;
        else duljina_gore = karte_igrac.length;

        if (karte_stol[(index_igraca + 3) % 4] != null) duljina_gore = karte_igrac.length - 1;
        else duljina_lijevo = karte_igrac.length;
    }


    //ovi forovi su za ostale igrace
    for (let i = 0; i < duljina_lijevo; i++) {
        let img = document.createElement("img");
        let raspon = 10 * duljina_lijevo;
        raspon /= 2;
        img.src = "images/cardBack.jpg";
        img.style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
        img.style.zIndex = '1';
        img.style.margin = `${-Math.abs(raspon - i * 10)}px`;
        desno.appendChild(img);
    }
    for (let i = 0; i < duljina_gore; i++) {
        let img = document.createElement("img");
        let raspon = 10 * duljina_gore;
        raspon /= 2;
        img.src = "images/cardBack.jpg";
        img.style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
        img.style.zIndex = '1';
        img.style.zIndex = '1';
        img.style.margin = `${-Math.abs(raspon - i * 10)}px`;
        gore.appendChild(img);
    }

    for (let i = 0; i < duljina_desno; i++) {
        let img = document.createElement("img");
        let raspon = 10 * duljina_desno;
        raspon /= 2;
        img.src = "images/cardBack.jpg";
        img.style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
        img.style.zIndex = '1';
        img.style.margin = `${-Math.abs(raspon - i * 10)}px`;
        lijevo.appendChild(img);
    }
}

//izgleda ok
//ova funkcija se treba odvijati u fazi izbora aduta
function pickAdut() {
    // Create the container div
    let container = document.createElement("div");
    container.style.width = "255px";
    container.style.height = "50px";
    container.style.background = "none";
    container.style.display = "flex";

    let text = document.createElement("div");
    text.style.color = "black";
    text.style.marginRight = "10px";
    text.textContent = "odaberi aduta";

    document.getElementById("table").appendChild(text);

    // Loop through the image URLs array and create image elements
    for (let i = 0; i < adutOptions.length; i++) {
        let image = document.createElement("img");
        image.src = adutOptions[i];
        image.style.width = "50px";
        image.style.height = "50px";


        if (index_igraca === (mjesa + 3) % 4) {
            image.id = adutOptionsMus[i];
        } else {
            image.id = adutOptions[i];
        }

        image.addEventListener("click", function () {
            switch (image.id[7]) {
                case 'h':
                    adut = 'h';
                    break;
                case 'k':
                    adut = 'k';
                    break;
                case 'p':
                    if (image.id[8] == 'a') adut = '-';
                    else adut = 'p';
                    break;
                case 't':
                    adut = 't';
                    break;
            }
            //pickedAdut = true;
            // console.log("zvanje: "+adut);
            updateAdut();
            document.getElementById("table").removeChild(container);
            document.getElementById("table").removeChild(text);
        });
        image.addEventListener("mouseover", function () {
            image.style.transform = "scale(1.2)";
            image.style.border = "2px solid yellow";
        })
        image.addEventListener("mouseout", function () {
            // Remove zoom effect on hover
            image.style.transform = "scale(1)";
            image.style.border = "none";
        });

        // Append the image to the container
        container.appendChild(image);
    }

    // Append the container to the document body or any desired parent element
    document.getElementById("table").appendChild(container);
}

function bacenaKarta(i) {
    switch (i) {
        case 0:
            bacenaKarta0();
            break;
        case 1:
            bacenaKarta1();
            break;
        case 2:
            bacenaKarta2();
            break;
        case 3:
            bacenaKarta3();
            break;
        case 4:
            bacenaKarta4();
            break;
        case 5:
            bacenaKarta5();
            break;
        case 6:
            bacenaKarta6();
            break;
        case 7:
            bacenaKarta7();
            break;
    }
}

//'ko nema u glavi ima u nogama
function bacenaKarta0() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta0",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta1() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta1",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta2() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta2",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta3() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta3",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta4() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta4",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta5() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta5",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta6() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta6",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function bacenaKarta7() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/bacenaKarta7",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function dohvatiZvanja() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/getZvanja",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function getHand() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/getHand",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                karte_igrac = response.object;
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function init() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/initGame",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                // Assign the received values to variables or update the necessary state
                faza = response.object['faza'];
                dupla = response.object['dupla'];
                max_bodova = response.object['max_bodova'];
                max_pobjeda = response.object['max_pobjeda'];
                na_potezu = response.object['na_potezu'];
                mjesa = response.object['mjesa'];
                imena_igraca = response.object['imena_igraca'];
                rezultat_igre = response.object['rezultat_igre'];
                rezultat_partije = response.object['rezultat_partije'];
                rezultat_djeljenja = response.object['rezultat_djeljenja'];
                zvanja = response.object['zvanja'];
                karte_stol = response.object['karte_stol'];
                karte_igrac = response.object['karte_igrac'];
                username = response.object['username'];

                for (index_igraca = 0; index_igraca < 4; index_igraca++) {
                    if (imena_igraca[index_igraca] == username) break;
                }

                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function kraj_partija() {
    return false;
}

function odigraj_partija() {
    while (1) {
        if (kraj_partija()) {
            //mozda postavi zastavicu
            break;
        }
        odigraj_dijeljenje();
    }
}


function odigraj_dijeljenje() {

    switch (faza) {
        case 2:
            console.log("case2 cekam adut iz odigraj_dijeljenje");
            cekaj_adut();
            break;
        case 3:
            console.log(karte_igrac);
            //napravi animaciju talona?
            console.log("case3 prikazi 8 karata");
            prikaziKarte();
            prikaziZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
            cekaj_potez();
            //prikaziZvanja();  // ANIMACIJA
            break;
        case 4:
        //zavrsio jedan krug bacanja
        // console.log("faza 4");
        // prikaziZvanja([[["images/7k.jpg","images/8k.jpg"], "jakov"]]);
        // cekaj_potez();
        case 5:
        //jos krugova
    }
}

function updateAdut() {
    switch (adut) {
        case 'p':
            $.ajax({
                url: "index.php?rt=game/setPik",
                data: {},
                method: "POST",
                dataType: "json",
                success: function (response) {
                    console.log(response.message);
                    init().then(function () {
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
            });
            break;
        case 'k':
            $.ajax({
                url: "index.php?rt=game/setKaro",
                data: {},
                method: "POST",
                dataType: "json",
                success: function (response) {
                    console.log(response.message);
                    init().then(function () {
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
            });
            break;
        case 't':
            $.ajax({
                url: "index.php?rt=game/setTref",
                data: {},
                method: "POST",
                dataType: "json",
                success: function (response) {
                    console.log(response.message);
                    init().then(function () {
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
            });
            break;
        case 'h':
            $.ajax({
                url: "index.php?rt=game/setHerc",
                data: {},
                method: "POST",
                dataType: "json",
                success: function (response) {
                    console.log(response.message);
                    init().then(function () {
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
            });
            break;
        case '-':
            $.ajax({
                url: "index.php?rt=game/setDalje",
                data: {},
                method: "POST",
                dataType: "json",
                success: function (response) {
                    cekaj_adut();
                }
            });
    }
}

//long pool
function cekaj_potez() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/awaitPotez",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                //drugacija faza:
                if (response.object['faza'] != 3) {
                    console.log("zakljucili smo da se promjenila faza");
                    init().then(function () {
                        //skupiKarte();   //ANIMACIJA
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
                //nisi ti na potezu:
                else if (response.object['na_potezu'] != index_igraca) {
                    console.log("netko je bacio kartu " + index_igraca);
                    //netko je bacio kartu
                    //get faza
                    init().then(function () {
                        prikaziKarteNaStolu();   //ANIMACIJA
                        cekaj_potez();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
                //ti si na potezu:
                else {
                    //tvoj karta je vec na stolu: (ovdje se promjeni faza)
                    if (response.object['karte_stol'] != null) {
                        zavrsiKrug();
                    }
                    //baci kartu
                    else {
                        pickKarta(); //display hands ima samo ispisivanje karata, ovdje se napravi da se neka moze kliknuti
                    }
                }
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

//long pool
function cekaj_adut() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/awaitAdut",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                //pickAdut();
                console.log(response.object);
                if (response.object['faza'] == faza) {
                    na_potezu = response.object["na_potezu"];
                    pickAdut();
                } else {
                    console.log("zakljucili smo da se promjenila faza");
                    init().then(function () {
                        odigraj_dijeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function zavrsiKrug() {
//prebacuje faza=4, karte_stol = [null,null,null,null], mjesa = (mjesa+1)%4, na_potezu = (mjesa+1+1)%4;
    $.ajax({
        url: "index.php?rt=game/zavrsiKrug",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            init().then(function () {
                skupiKarte();   //ANIMACIJA
                odigraj_dijeljenje();
            }).catch(function (error) {
                console.error(error);
            });
        }
    });
}

function kraj_bela() {
    return false;
}

function odigraj_bela() {

    while (1) {
        if (kraj_bela()) {
            //mozda postavi zastavicu
            break;
        }
        odigraj_partija();
    }
}

function prikaziAdut() {
    img = document.createElement('img');
    img.src = adut;
    document.getElementById('adut-box').appendChild(img);
}

function ispisiImenaIgraca() {
    let i = 0;
    while (imena_igraca[i] !== username) {
        i++;
    }
    document.getElementById("enemy-rt").textContent = (imena_igraca[(i + 1) % 4]);
    document.getElementById("ally-name").textContent = (imena_igraca[(i + 2) % 4]);
    document.getElementById("enemy-lt").textContent = (imena_igraca[(i + 3) % 4]);
}

//zvanja = [([ , , ], jakov), ([ , , , ], jakov), ([ , , ], andrija))]
function prikaziZvanja(zvanja) {
    if (zvanja === null) return;
    let stol = document.getElementById('karte-na-stolu');
    console.log(zvanja.length);
    for (let i = 0; i < zvanja.length; i++) {
        let zvanje = document.createElement('div');
        zvanje.textContent = zvanja[i][1];
        console.log(zvanja[i][0]);
        for (let j = 0; j < zvanja[i][0].length; j++) {
            raspon = zvanja[i][0].length;
            let img = document.createElement('img');
            img.src = zvanja[i][0][j];
            console.log(img.src);
            img.style.transform = `translate(${0}px, ${Math.abs(raspon - i * 10) - 10}px) rotate(${-raspon + i * 10}deg)`;
            img.style.zIndex = '1';
            img.style.margin = `${-Math.abs(raspon - i * 10)}px`;
            zvanje.appendChild(img);
        }
        stol.appendChild(zvanje);

        setTimeout(function () {
            stol.removeChild(zvanje);
        }, 3000);
    }
}

function prikaziRezultatDjeljenja() {
    mi = document.getElementById('mi');
    vi = document.getElementById('vi');
    mi.textContent = rezultat_partije[0];
    vi.textContent = rezultat_partije[1];
}

$(document).ready(function () {
    init().then(function () {
        ispisiImenaIgraca();
        karte_stol[1] = "kk.jpg";
        prikaziKarteNaStolu();
        console.log(karte_igrac);
        prikaziKarte();
        odigraj_dijeljenje();
    }).catch(function (error) {
        console.error(error);
    });
});