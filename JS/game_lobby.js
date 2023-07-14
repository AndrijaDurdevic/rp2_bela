let team1 = [];
let team2 = [];

function start() {

    $.ajax({
        url : "index.php?rt=lobby/getPlayers",
        data : {},
        method : "POST",
        dataType : "json",
        success : function(resp) {
            console.log(resp.msg);
            update_hands();
            for(let i=0; i<4; i++) {
                disable_hand(i);    // disable all hands
                wait_turn(i);   // i-th player asks the server to be notified about their turn
            }
        }
    });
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
    clickable();    // make cards clickable
    callable();     // button for akužavanje (for now just skips turn)
}