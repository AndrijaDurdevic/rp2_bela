var count;

function awaitPublicGames() {
    $.ajax({
        url: 'index.php?rt=lobby/awaitPublicGames',
        data: {},
        method: 'POST',
        dataType: "json",
        success: function (response) {
            console.log(response.object);
            azuriraj(response.object);
            awaitPublicGames();
        },
    });
}

function publicGames() {
    return new Promise(function(resolve, reject) {
        $.ajax({
            url: 'index.php?rt=lobby/getPublicGames',
            data: {},
            method: 'POST',
            dataType: "json",
            success: function (response) {
                console.log(response.object);
                azuriraj(response.object);
                resolve();
            },
            error: function(xhr, status, error) {
                reject(error); // Reject the promise if there's an error
            }
        });
      });
  }
  
function azuriraj(availableGames){
    tablica = document.getElementById("public-partije");
    while (tablica.firstChild) {
        tablica.removeChild(tablica.firstChild);
    }
    let headerRow = document.createElement('tr');
    let idHeaderCell = document.createElement('td');
    idHeaderCell.textContent = 'id partije';
    headerRow.appendChild(idHeaderCell);
    let playersHeaderCell = document.createElement('td');
    playersHeaderCell.textContent = 'broj igrača';
    headerRow.appendChild(playersHeaderCell);
    tablica.appendChild(headerRow);

    for (let i = 0; i < availableGames.length; i++){
        let red = document.createElement('tr');
        red.classList.add('hover-effect');
        let cellId = document.createElement('td');
        cellId.textContent = availableGames[i].id;
        red.appendChild(cellId);
        let cellNumPlayers = document.createElement('td');
        cellNumPlayers.textContent = availableGames[i].broj_igraca+"/4";
        red.addEventListener("mouseenter", (function(row) {
            return function() {
                // Add animation on hover (e.g., increase size)
                row.style.transform = "scale(1.2)";
                row.style.transition = "transform 0.3s ease"; // Add smooth transition
            };
        })(red));

        red.addEventListener("mouseleave", (function(row) {
            return function() {
                // Remove animation on hover-out (reset size)
                row.style.transform = "scale(1)";
            };
        })(red));

        red.addEventListener("click", function (){
            //otvori partiju
        });
        red.appendChild(cellNumPlayers);
        tablica.appendChild(red);
    }
}

$(document).ready(function() {
<<<<<<< HEAD
    publicGames().then(function() {
        awaitPublicGames();
    }).catch(function(error) {
        console.error(error);
    });
=======
    publicGames();
    awaitPublicGames();
>>>>>>> c59b5bbbfcdd70e2f101f0075a44b10c0f6219f3
});
