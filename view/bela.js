let cardsAtStart = [
    '../images/ah.jpg', '../images/at.jpg', '../images/ak.jpg', '../images/ap.jpg',
    '../images/kh.jpg', '../images/kt.jpg', '../images/kk.jpg', '../images/kp.jpg',
    '../images/bh.jpg', '../images/bt.jpg', '../images/bk.jpg', '../images/bp.jpg',
    '../images/jh.jpg', '../images/jt.jpg', '../images/jk.jpg', '../images/jp.jpg',
    '../images/xh.jpg', '../images/xt.jpg', '../images/xk.jpg', '../images/xp.jpg',
    '../images/9h.jpg', '../images/9t.jpg', '../images/9k.jpg', '../images/9p.jpg',
    '../images/8h.jpg', '../images/8t.jpg', '../images/8k.jpg', '../images/8p.jpg',
    '../images/7h.jpg', '../images/7t.jpg', '../images/7k.jpg', '../images/7p.jpg'];



//player hands iz baze
let your = [];
let enemy1 = [];
let ally = [];
let enemy2 = [];

let pointsWe = 0;
let pointsThey = 0;

let dealer = 1;

//dealer+1
let currentOnTurn = 2;

let adutOptions = ['../images/herc.png', '../images/karo.png', '../images/pik.png', '../images/tref.png', '../images/pass.png'];

let adut = 'none';

let roundOver = false;

let yourTurn = true;

let cardTrown = false;

let currentTurn = 9;

function isYourTurn (currentOnTurn) {
    if (currentOnTurn == 1){
        yourTurn = true;
    }
}

function shuffleDeck(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}



//ovdje se dodjeljuju karte igracima
function dealCards(cards) {
    for (let i = 0; i < 6; i++) {
        your.push(cards[0]);
        cards.shift();
    }
    for (let i = 6; i < 12; i++) {
        enemy1.push(cards[0]);
        cards.shift();
    }
    for (let i = 12; i < 18; i++) {
        ally.push(cards[0]);
        cards.shift();
    }
    for (let i = 18; i < 24; i++) {
        enemy2.push(cards[0]);
        cards.shift();
    }
}

//tu je vecina
function displayHands() {

    //uzme elemente iz bela.html preko id
    let you = document.getElementById("your-hand");
    let right = document.getElementById("opponent1");
    let top = document.getElementById("ally-hand");
    let left = document.getElementById("opponent2");

    //remove all cards from display
    you.innerHTML = "";
    right.innerHTML = "";
    top.innerHTML = "";
    left.innerHTML = "";


    //ovaj for je za prikazivanje slika karata i animacije
    for (let i = 0; i < your.length; i++) {
        let img = document.createElement("img");
        img.src = your[i];
        img.id = your[i];
        img.addEventListener("mouseover", function () {
            img.style.transform = "scale(1.2)";
            img.style.border = "2px solid yellow";
        })
        img.addEventListener("mouseout", function () {
            // Remove zoom effect on hover
            img.style.transform = "scale(1)";
            img.style.border = "none";
        });
        img.addEventListener("click", function (){
            if (yourTurn == true && adut != "none" && cardTrown == false){
                you.removeChild(img);
                throwCard(img);
                img.removeEventListener("mouseover");
            }
        })
        you.appendChild(img);
    }

    //ovi forovi su za ostale igrace
    for (let i = 0; i < enemy1.length; i++) {
        let img = document.createElement("img");
        img.src = "../images/cardBack.jpg";
        right.appendChild(img);
    }
    for (let i = 0; i < ally.length; i++) {
        let img = document.createElement("img");
        img.src = "../images/cardBack.jpg";
        top.appendChild(img);
    }

    for (let i = 0; i < enemy1.length; i++) {
        let img = document.createElement("img");
        img.src = "../images/cardBack.jpg";
        left.appendChild(img);
    }
}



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

        image.id = adutOptions[i];

        image.addEventListener("click", function () {
            if (image.id != "images/pass.png") {
                adut = image.id;
            } else {
                //sljedeci igrac bira aduta
            }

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
    if (adut !== "none" && currentTurn !== 9){

    }
}

//ovo bi trebala bit animacija bacanja
function throwCard(card) {
    let table = document.getElementById("table");
    let targetX = table.innerWidth;
    let targetY = table.innerHeight;
    let rotaiton = Math.random() * 10 - 5;
    table.appendChild(card);
    cardTrown = true;
}

//ova funkcija je main, ti razmisli kak bi to tocno trebalo funkcionirati.
// Ja sam ovo sebi za testiranje napravio kao jednu pratiju do 162 ali nije radilo..
//displayHands() se treba pozvati svakom korisniku kad god neko baci kartu
function oneGame() {

    currentTurn = 9;
    let cards = cardsAtStart;
    dealer = (dealer + 1) % 4;
    currentOnTurn = (dealer + 1) % 4;
    dealCards(shuffleDeck(cards));
    displayHands();
    while (currentTurn > 0){
        oneTurn(shuffleDeck(cards));
        currentTurn--;
    }
    displayHands();
}

oneGame();

