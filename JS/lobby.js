function publicGames() {
    $.ajax({
        url: 'index.php?rt=lobby/getPublicGames',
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