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
        }
    });
}

function update_game_lobby(pozicija) {
    team1.push(pozicija[0]);
    team1.push(pozicija[2]);

    team2.push(pozicija[1]);
    team2.push(pozicija[3]);

    tim1 = document.getElementById("team1");
    tim2 = document.getElementById("team2");

    igrac11 = document.createElement('p');
    igrac12 = document.createElement('p');
    igrac21 = document.createElement('p');
    igrac22 = document.createElement('p');

    igrac11.textContent = team1[0];
    igrac12.textContent = team1[1];
    if (isTeamFull(tim1)){
        tim1.addEventListener('click', function (){
            joinTeam(tim1);
        });
    }
    if (isTeamFull(tim2)){
        tim2.addEventListener('click',  function (){
            joinTeam(tim2);
        });
    }

    igrac21.textContent = team2[0];
    igrac22.textContent = team2[1];

    tim1.appendChild(igrac11);
    tim1.appendChild(igrac12);
    tim2.appendChild(igrac21);
    tim2.appendChild(igrac22);
}

function start() {
    $.ajax({
        url: "index.php?rt=lobby/setTeam",
        data: {},
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            update_game_lobby(response.object);
        }
    });
}

function isTeamFull(team) {
    if (team.length < 2) {
        return true;
    }
}

function pickedTeam (team) {

    if ( team === team1) {
        $.ajax({
            url: 'index.php?rt=lobby/getTeam1',
            data: {},
            method: 'POST',
            dataType: "json",
            success: function (response) {
                console.log(response.message)
            }
        });
    }
    if ( team === team2) {
        $.ajax({
            url: 'index.php?rt=lobby/getTeam2',
            data: {},
            method: 'POST',
            dataType: "json",
            success: function (response) {
                console.log(response.message)
            }
        });
    }
}
function joinTeam0() {
    var tim = 0;
    var data = {
        tim: tim // Assuming `tim` is an input element
    };
    console.log("try join team 0");
    $.ajax({
        url: "index.php?rt=lobby/setTeam",
        data: data,
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            update_game_lobby(response.object);
        }
    });
}

function joinTeam1() {
    console.log("try join team 1");
    var tim = 1;
    var data = {
        tim: tim // Assuming `tim` is an input element
    };

    $.ajax({
        url: "index.php?rt=lobby/setTeam",
        data: data,
        method: "POST",
        dataType: "json",
        success: function (response) {
            console.log(response.message);
            update_game_lobby(response.object);
        }
    });
}



function main() {

    start();    // create an new table in the database
    // clickable();    // make cards clickable
    // callable();     // button for akužavanje (for now just skips turn)
}

start();
