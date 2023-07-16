let team1 = [];
let team2 = [];


function start() {
    $.ajax({
        url: "index.php?rt=lobby/getPlayerTeams",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            update_game_lobby(response.object);
            gameFull(response.object);
        }
    });
}

function gameFull(object){
    let popunjeno = true;
    for(let i = 0; i < 4; i++){
        if(object[i] == '-'){
            popunjeno = false;
            break;
        }
    }
    //TODO bilo bi bolje da se u ovom slucaju pojavi gumb koji vodu u igru
    if(popunjeno) zapocniIgru();
}

function startLongPolling() {
    $.ajax({
        url: "index.php?rt=lobby/awaitChange",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            update_game_lobby(response.object);
            gameFull(response.object);
        },
        error: function (xhr, status, error) {
            // Handle error condition if needed
        }
    });
}

function update_game_lobby(pozicija) {
    team1 = [];
    team2 = [];

    team1.push(pozicija[0]);
    team1.push(pozicija[2]);

    team2.push(pozicija[1]);
    team2.push(pozicija[3]);

    tim1 = document.getElementById("team1");
    tim2 = document.getElementById("team2");

    // Clear old content
    tim1.innerHTML = "";
    tim2.innerHTML = "";

    igrac11 = document.createElement('p');
    igrac12 = document.createElement('p');
    igrac21 = document.createElement('p');
    igrac22 = document.createElement('p');

    igrac11.textContent = team1[0];
    igrac12.textContent = team1[1];

    igrac21.textContent = team2[0];
    igrac22.textContent = team2[1];

    tim1.appendChild(igrac11);
    tim1.appendChild(igrac12);
    tim2.appendChild(igrac21);
    tim2.appendChild(igrac22);
}

function isTeamFull(team) {
    if (team.length < 2) {
        return true;
    }
}

function pickedTeam(team) {
    if (team === team1) {
        $.ajax({
            url: 'index.php?rt=lobby/setTeam0',
            data: {},
            method: 'POST',
            dataType: "json",
            success: function (response) {
                console.log(response.message);
                update_game_lobby(response.object);
                gameFull(response.object);
            }
        });
    }
    if (team === team2) {
        $.ajax({
            url: 'index.php?rt=lobby/setTeam1',
            data: {},
            method: 'POST',
            dataType: "json",
            success: function (response) {
                console.log(response.message);
                update_game_lobby(response.object);
                gameFull(response.object);
            }
        });
    }
}

function decrementTime() {
    const countdownElement = document.getElementById('countdown');
    if (time > 0) {
        time--;
        countdownElement.innerText = time.toString();
    }
    else {
        clearInterval(timer);
        alert('Time is up!');
    }
}

function zapocniIgru() {
    // zapocniOdbrojavanje
    window.location.href = "index.php?rt=game";
    // window.location.href = "view/bela.html";
}

function main() {
    start();
    setInterval(start, 2000); // Call the start function every second
}

$(document).ready(function() {
    main();
});