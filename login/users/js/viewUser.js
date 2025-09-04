jQuery(document).ready(function() {
    let togOn = $("#togOn");
    let togOff = $("#togOff");
    let activeStatus = $("span#active");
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
});