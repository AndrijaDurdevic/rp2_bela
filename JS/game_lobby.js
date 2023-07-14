let team1 = [];
let team2 = [];

function start() {
    console.log("barem ulazi u funkciju");
    $.ajax({
        url : "index.php?rt=lobby/getPlayerTeams",
        data : {},
        method : "POST",
        dataType : "json",
        success : function(response) {
            console.log("uspjesno zvanje");
            //update_game_lobby(response.object);
        }
    });
}

function update_game_lobby(positions){

}


function isTeamFull(team){
    if (team.length < 2) {
        return true;
    }
}

function joinTeam(team) {
    wantedTeam = document.getElementById(team);

    if (isTeamFull(wantedTeam)) {
    }
}
function main() {

    start();    // create an new table in the database
    // clickable();    // make cards clickable
    // callable();     // button for akužavanje (for now just skips turn)
}

start();
