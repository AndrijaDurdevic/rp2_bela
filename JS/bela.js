let cardsAtStart = [
    'images/ah.jpg', 'images/at.jpg', 'images/ak.jpg', 'images/ap.jpg',
    'images/kh.jpg', 'images/kt.jpg', 'images/kk.jpg', 'images/kp.jpg',
    'images/bh.jpg', 'images/bt.jpg', 'images/bk.jpg', 'images/bp.jpg',
    'images/jh.jpg', 'images/jt.jpg', 'images/jk.jpg', 'images/jp.jpg',
    'images/xh.jpg', 'images/xt.jpg', 'images/xk.jpg', 'images/xp.jpg',
    'images/9h.jpg', 'images/9t.jpg', 'images/9k.jpg', 'images/9p.jpg',
    'images/8h.jpg', 'images/8t.jpg', 'images/8k.jpg', 'images/8p.jpg',
    'images/7h.jpg', 'images/7t.jpg', 'images/7k.jpg', 'images/7p.jpg'];

let adut = '-';

let adutOptions = ['images/herc.png', 'images/karo.png', 'images/pik.png', 'images/tref.png', 'images/pass.png'];
let adutOptionsMus = ['images/herc.png', 'images/karo.png', 'images/pik.png', 'images/tref.png'];


let roundOver = false;

//vjvr bi bilo korisno cuvat poziciju u ovom (pa se moze usporedivat u tablici s na_redu)
let yourTurn = true;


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
var auzmes;
var na_zvanju;
var DEBUG = true;

function removeNodeChildren(node) {
    if (node != null) {
        const children = node.children;
        for (let i = 0; i < children.length; i++) {
            if (children[i] == null) continue;
            node.removeChild(children[i]);
        }
    }
}

//analogon ovom je valjda dohvati vlastite karte s baze
//ovdje se dodjeljuju karte igracima
//OBAVLJA SE U INIT
// function podijeli_karte(cards) {
//     karte_igrac = cards;
// }

function clearCardsOnTable() {
    let top = document.getElementById('top');
    let left = document.getElementById('left');
    let right = document.getElementById('right');
    let bot = document.getElementById('bot');

    if (top != null) removeNodeChildren(top);
    if (left != null) removeNodeChildren(left);
    if (right != null) removeNodeChildren(right);
    if (bot != null) removeNodeChildren(bot);
}

var cardsSet = false;

function displayCardsOnTable() {
    if (cardsSet) clearCardsOnTable();
    else cardsSet = true;

    let top = document.getElementById('top');
    let left = document.getElementById('left');
    let right = document.getElementById('right');
    let bot = document.getElementById('bot');

    for (let i = 0; i < karte_stol.length; i++) {
        if (karte_stol[i] == null) continue;
        else {
            let img = document.createElement("img");
            img.src = "images/" + karte_stol[i]['slika'];
            if (i == index_igraca) {
                if (bot != null) bot.appendChild(img);
            }
            if (i == (index_igraca + 1) % 4) {
                img.style.transform = `rotate(90deg)`;
                if (right != null) right.appendChild(img);
            }
            if (i == (index_igraca + 2) % 4) {
                if (top != null) top.appendChild(img);
            }
            if (i == (index_igraca + 3) % 4) {
                img.style.transform = `rotate(90deg)`;
                if (left != null) left.appendChild(img);
            }
        }
    }
}


function pickCard() {
    const ruka = document.getElementById("your-hand");
    const karte = ruka.children;
    let raspon = 10 * karte.length;
    raspon /= 2;

    for (let i = 0; i < karte.length; i++) {
        // karte[i].removeEventListener("click", function () {
        //     if (1) {
        //         karte_stol.push(karte[i]);
        //         displayCardsOnTable();
        //         ruka.removeChild(karte[i]);
        //     }
        // });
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
            karte[i].removeEventListener("click", arguments.callee);
            karte[i].removeEventListener("mouseover", arguments.callee);
            karte[i].removeEventListener("mouseout", arguments.callee);
            //ajax poziv za azuriranje baze
            // bacenaKarta(i);
            bacenaKarta(i).then(function () {
                init().then(function () {
                    displayCardsInHand();
                    displayCardsOnTable();
                    playDjeljenje();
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

function displayCardsInHand() {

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
    container.style.marginRight = "150px";


    let text = document.createElement("div");
    text.style.color = "black";
    text.style.marginRight = "10px";
    text.textContent = "odaberi aduta";

    document.getElementById("table").appendChild(text);

    let options = [];
    if (index_igraca == mjesa) {
        options = adutOptionsMus;
    } else {
        options = adutOptions;
    }
    // Loop through the image URLs array and create image elements
    for (let i = 0; i < options.length; i++) {
        let image = document.createElement("img");
        image.src = options[i];
        image.style.width = "50px";
        image.style.height = "50px";
        image.id = options[i];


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
    return new Promise(function (resolve, reject) {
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
        resolve();
    });
}

//'ko nema u glavi ima u nogama
function bacenaKarta0() {

    $.ajax({
        url: "index.php?rt=game/bacenaKarta0",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta0");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta1() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta1",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta1");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta2() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta2",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta2");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta3() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta3",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta3");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta4() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta4",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta4");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta5() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta5",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta5");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta6() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta6",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta6");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function bacenaKarta7() {
    $.ajax({
        url: "index.php?rt=game/bacenaKarta7",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            // resolve(); // Resolve the promise to indicate success
        },
        error: function (xhr, status, error) {
            console.log("greska u bacenaKarta7");
            reject(error); // Reject the promise if there's an error
        }
    });
}

function getZvanja() {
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
                console.log("greska u getZvanja");
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

// function getKarteNaStolu() {
//     return new Promise(function (resolve, reject) {
//         $.ajax({
//             url: "index.php?rt=game/getKarteNaStolu",
//             data: {},
//             method: "POST",
//             dataType: "json",
//             success: function (response) {
//                 console.log("Iz getKarteNaStolu: "+response.object);
//                 karte_stol = response.object;
//                 resolve(); // Resolve the promise to indicate success
//             },
//             error: function (xhr, status, error) {
//                 console.log("greska u getKarteNaStolu");
//                 reject(error); // Reject the promise if there's an error
//             }
//         });
//     });
// }

function getHand() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/getHand",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log("Iz getHand: " + response.object);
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
                auzmes = response.object['auzmes'];
                na_zvanju = response.object['na_zvanju'];
                adut = response.object['adut'];

                for (index_igraca = 0; index_igraca < 4; index_igraca++) {
                    if (imena_igraca[index_igraca] == username) break;
                }
                console.log("izvrsena inicijalizacija, indeks igraca: " + index_igraca + ", karte na stolu: " + karte_stol);
                if (DEBUG == true){
                    DEBUGprintNumbers();
                }
                if (adut != '-'){
                    displayAdut();
                }
                if (1){
                    button = document.getElementById("auzmis-b");
                    button.removeEventListener("click", function(){});
                    button.remove();
                }
                if(faza == 3 || faza == 4){
                    button.textContent = "auzmis";
                    button.id = "auzmis-b";
                    document.getElementById("auzmis").appendChild(button);
                    button.addEventListener("click", buttonClickHandler); // Optional: Add a click event handler

                    var button = document.getElementById("myButton");
                    button.addEventListener("click", function () {
                        //pozovi funkciju iz djeljenja koja dodjeli bodove ovisno postoji li auzmes

                    });
                }
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                console.log("greska u init");
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

function clearNodeChildren(node) {
    if (node == null) return;
    while (node.firstChild) {
        node.removeChild(node.firstChild);
    }
}


function DEBUGprintNumbers() {
    let table = document.getElementById('DEBUG-table');

    clearNodeChildren(table);

    // Create a function to add a new row with key-value pair
    function addRow(key, value) {
        let row = document.createElement('tr');
        let svojstvo = document.createElement('td');
        let sadrzaj = document.createElement('td');
        svojstvo.innerHTML = key;
        sadrzaj.innerHTML = value;
        row.appendChild(svojstvo);
        row.appendChild(sadrzaj);
        table.appendChild(row);
    }

    addRow("na_potezu:", imena_igraca[na_potezu]);
    addRow("faza:", faza);
    addRow("mjesa:", imena_igraca[mjesa]);
    addRow("rezultat_partije:", rezultat_partije);
    addRow("rezultat_djeljenja:", rezultat_djeljenja);
    if (!karte_stol.every(element => element === null)) {
        for (let i = 0; i < karte_stol.length; i++) {
            if (karte_stol[i] != null) {
                addRow("karte_stol:", karte_stol[i]['slika']);
            }
        }
    } else {
        addRow("karte_stol:", 'none');
    }
    addRow("zvanja:", zvanja);
    addRow("index_igraca:", index_igraca);
    if (adut != '-'){
        addRow("adut", adut);
    }
    addRow('auzmes', auzmes);
}


function isPartijaOver() {
    if (rezultat_igre[0] === max_pobjeda || rezultat_igre[1] === max_pobjeda) {
        return true;
    }
    return false;
}

function isDjeljenjeOver() {
    if (rezultat_djeljenja[0] >= max_bodova || rezultat_djeljenja[1] >= max_bodova) {
        return true;
    }
    return false;
}

function playPartija() {
    while (1) {
        if (isPartijaOver()) {
            break;
        }
        playDjeljenje();
    }
}


function playDjeljenje() {
    switch (faza) {
        case 2:
            console.log("faza 2 cekam adut iz playDjeljenje");
            waitForAdut();
            break;
        case 3:
            console.log("iz playDjeljenje: " + karte_igrac);
            //napravi animaciju talona?
            console.log("faza 3 prikazi 8 karata");
            // displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
            //faza = 4;
            // init().then(function () {
            //     displayCardsInHand();
            //     displayCardsOnTable();
            //     waitPotez();
            // }).catch(function (error) {
            //     console.error(error);
            // });
            waitPotez();
            break;
        case 4:
            //baci kartu
            console.log("faza 4, sljedeci krug");
            // displayCardsOnTable();
            // displayCardsInHand();
            waitPotez();
            break;
        case 5:
            console.log("faza 5, kraj djeljenja");
            //pribrajaju se bodovi, zavrsilo je djeljenje
            return;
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
                        displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
                        setTimeout(function () {
                        }, 3000);
                        displayCardsInHand();
                        displayCardsOnTable();
                        playDjeljenje();
                    }).catch(function (error) {
                        console.log("greska u setPik");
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
                        displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
                        setTimeout(function () {
                        }, 3000);
                        displayCardsInHand();
                        displayCardsOnTable();
                        playDjeljenje();
                    }).catch(function (error) {
                        console.log("greska u setKaro");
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
                        displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
                        setTimeout(function () {
                        }, 3000);
                        displayCardsInHand();
                        displayCardsOnTable();
                        playDjeljenje();
                    }).catch(function (error) {
                        console.log("greska u setTref");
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
                        displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
                        setTimeout(function () {
                        }, 3000);
                        displayCardsInHand();
                        displayCardsOnTable();
                        playDjeljenje();
                    }).catch(function (error) {
                        console.log("greska u herc");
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
                    waitForAdut();
                }
            });
    }
}

//long pool
function waitPotez() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/awaitPotez",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                //drugacija faza:
                if (response.object['faza'] != faza) {
                    console.log("zakljucili smo da se promjenila faza");
                    init().then(function () {
                        displayCardsOnTable();
                        displayCardsInHand();
                        playDjeljenje();
                    }).catch(function (error) {
                        console.log("greska u liniji 794");
                        console.error(error);
                    });
                }
                //nisi ti na potezu:
                else if (response.object['na_potezu'] != index_igraca) {
                    console.log("netko je bacio kartu " + index_igraca);
                    //netko je bacio kartu
                    //get faza
                    init().then(function () {
                        displayCardsOnTable();
                        displayCardsInHand();
                        waitPotez();
                    }).catch(function (error) {
                        console.log("greska u liniji 809");
                        console.error(error);
                    });
                }
                //ti si na potezu:
                else {
                    //tvoj karta je vec na stolu: (ovdje se promjeni faza)
                    //console.log(response.object['karte_na_stolu']);
                    if (response.object['karte_na_stolu'][index_igraca] !== null) {
                        console.log("misli da je vec karta na stolu");
                        init().then(function () {
                            displayCardsOnTable();
                            displayCardsInHand();
                            zavrsiKrug();
                        }).catch(function (error) {
                            console.log("greska u liniji 825");
                            console.error(error);
                        });
                    }
                    //baci kartu
                    else {
                        init().then(function () {
                            displayCardsOnTable();
                            displayCardsInHand();
                            pickCard(); //display hands ima samo ispisivanje karata, ovdje se napravi da se neka moze kliknuti
                        }).catch(function (error) {
                            console.log("greska u liniji 837");
                            console.error(error);
                        });
                    }
                }
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                console.log("greska u waitPotez");
                reject(error); // Reject the promise if there's an error
            }
        });
    });
}

//long pool
function waitForAdut() {
    return new Promise(function (resolve, reject) {
        $.ajax({
            url: "index.php?rt=game/awaitAdut",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                if (response.object['faza'] == faza) {
                    na_potezu = response.object["na_potezu"];
                    console.log(na_potezu);
                    pickAdut();
                } else {
                    console.log("zakljucili smo da se promjenila faza");
                    init().then(function () {
                        displayCardsInHand();
                        displayCardsOnTable();
                        displayZvanja([[["images/7k.jpg", "images/8k.jpg"], "jakov"]]);
                        setTimeout(function () {
                        }, 3000);
                        playDjeljenje();
                    }).catch(function (error) {
                        console.error(error);
                    });
                }
                resolve(); // Resolve the promise to indicate success
            },
            error: function (xhr, status, error) {
                console.log("greska u waitForAdut");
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
                displayCardsOnTable();
                displayCardsInHand();
                playDjeljenje();
            }).catch(function (error) {
                console.error(error);
            });
        }
    });
}

function zoviAuzmes() {
    //slicno kao zavrsi krug
    //prebacuje faza=4, karte_stol = [null,null,null,null], mjesa = (mjesa+1)%4, na_potezu = (mjesa+1+1)%4;
        $.ajax({
            url: "index.php?rt=game/zoviAuzmes",
            data: {},
            method: "POST",
            dataType: "json",
            success: function (response) {
                console.log(response.message);
                init().then(function () {
                    playDjeljenje();
                }).catch(function (error) {
                    console.error(error);
                });
            }
        });
    }

function krajBela() {
    return false;
}

function odigrajBela() {

    while (1) {
        if (krajBela()) {
            break;
        }
        playPartija();
    }
}

function displayAdut() {
    let img = document.createElement('img');
    if (adut == 'k') {
        img.src = "images/karo.png";
    }
    if (adut == 'p') {
        img.src = "images/pik.png"
    }
    if (adut == 't') {
        img.src = "images/tref.png"
    }
    if (adut == 'h') {
        img.src = "images/herc.png"
    }
    img.style.width = "50px";
    img.style.height = "50px";
    //if(index_igraca_koji_zove == null)
    let razlika = index_igraca - na_zvanju;
    let playerAdut = null;
    if (razlika == 0) {
        playerAdut = document.getElementById('you');
        img.style.top = "700px";
        img.style.height = "680px";
    }
    if (razlika == -1 || razlika == 3) {
        playerAdut = document.getElementById('enemy-rt');
        img.style.top = "400px";
        img.style.left = "1030px";
    }
    if (razlika == -3 || razlika == 1) {
        playerAdut = document.getElementById('enemy-lt');
        img.style.top = "400px";
        img.style.left = "680px";
    }
    if (razlika == -2 || razlika == 2) {
        playerAdut = document.getElementById('ally-name');
        img.style.top = "100px";
        img.style.left = "680px";
    }

    clearNodeChildren(playerAdut);
    playerAdut.appendChild(img);
}

function displayPlayerNames() {
    let i = 0;
    while (imena_igraca[i] !== username) {
        i++;
    }
    document.getElementById("enemy-rt").textContent = (imena_igraca[(i + 1) % 4]);
    document.getElementById("ally-name").textContent = (imena_igraca[(i + 2) % 4]);
    document.getElementById("enemy-lt").textContent = (imena_igraca[(i + 3) % 4]);
}

//zvanja = [([ , , ], jakov), ([ , , , ], jakov), ([ , , ], andrija))]
function displayZvanja(zvanja) {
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
            while (stol.firstChild) {
                stol.removeChild(stol.firstChild);
            }
        }, 2500);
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
        displayPlayerNames();
        displayCardsOnTable();
        displayCardsInHand();
        playDjeljenje();
    }).catch(function (error) {
        console.error(error);
    });
});