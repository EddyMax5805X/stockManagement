jQuery(document).ready(function() {
    let togOn = $("#togOn");
    let togOff = $("#togOff");
    let activeStatus = $("#active");

    //add method to verify user level and then show the allowed buttons
    let userLevel = 1;
    if (userLevel != 1) {
        togOff.css("display", "none");
        togOn.css("display", "none");
        $("a:contains('Modificar')").css("display", "none");
    } else { // Editor
        $("a:contains('Modificar')").css("display", "block");
        if (activeStatus.text() === "Sim") {
            togOn.css({
                display: "none"
            });
            togOff.css({
                "display": "block"
            });
            activeStatus.css("color", "var(--primary) !important");
        } else {
            togOn.css("display", "block");
            togOff.css("display", "none");
            activeStatus.css({
                color: "var(--danger) !important"
            });
        }
    }
});