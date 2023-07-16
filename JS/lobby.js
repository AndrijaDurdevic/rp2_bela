function publicGames() {
    $.ajax({
        url: 'index.php?rt=lobby/getPublicGames',
        data: {},
        method: 'POST',
        dataType: "json",
        success: function (response) {
            // Process the response (array of games) here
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
                let red = document.createElement('tr');
                red.classList.add('hover-effect');
                let cellId = document.createElement('td');
                cellId.textContent = response[i].id;
                red.appendChild(cellId);
                let cellNumPlayers = document.createElement('td');
                let br = 4;
                for (let j = 0; j < response[i].imena_igraca.length; j++){
                    if (response[i].imena_igraca[j] === '-'){
                        br--;
                    }
                }
                cellNumPlayers.textContent = br;
                if (br === 4){
                    cellNumPlayers.style.color = 'red';
                }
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
        },
    });
}


publicGames();
