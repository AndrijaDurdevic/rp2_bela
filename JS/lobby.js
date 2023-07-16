function publicGames() {
    $.ajax({
        url: 'index.php?rt=lobby/getPublicGames',
        data: {},
        method: 'POST',
        dataType: "json",
        success: function (response) {
            // Process the response (array of games) here
            console.log(response);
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

            for (let i = 0; i < response.length; i++){
                red = document.createElement('tr');
                red.classList.add('hover-effect');
                cellId = document.createElement('td');
                cellId.textContent = response[i].id;
                red.appendChild(cellId);
                cellNumPlayers = document.createElement('td');
                let br = 4;
                for (let j = 0; j < response[i].imena_igraca.length; j++){
                    if (response[i].imena_igraca[j] === '-'){
                        br--;

                    }
                    else {
                        continue;
                    }
                }cellNumPlayers.textContent = br;
                red.addEventListener("click", function (){

                })
                red.appendChild(cellNumPlayers);
                tablica.appendChild(red);
            }
        },
    });
}

publicGames();
