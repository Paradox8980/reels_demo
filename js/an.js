// anch
let anchorAd = "/23302694015/D_Ancher_1"
// let anchorAd = "/6355419/Travel/Europe/Anchor"

window.googletag = window.googletag || { cmd: [] };
let anchorSlot;
googletag.cmd.push(() => {
    anchorSlot = googletag.defineOutOfPageSlot(
        anchorAd,
        googletag.enums.OutOfPageFormat.TOP_ANCHOR
    );
    if (anchorSlot) {
	// console.log("My achorSlot is showing")
        anchorSlot.addService(googletag.pubads());
    }
    googletag.pubads().enableSingleRequest();
    googletag.pubads().collapseEmptyDivs();
    googletag.enableServices();
});
let interstialAd = "/23302694015/D_Inter_1"
// let interstialAd = "/6355419/Travel/Europe/France/Paris"
// int
window.googletag = window.googletag || { cmd: [] };
let interstitialSlot;
googletag.cmd.push(() => {
    interstitialSlot = googletag.defineOutOfPageSlot(
        interstialAd,
        googletag.enums.OutOfPageFormat.INTERSTITIAL,
    );

    if (interstitialSlot) {
	// console.log("My interstitial is showing")
        interstitialSlot.addService(googletag.pubads()).setConfig({
            interstitial: {
                triggers: {
                    navBar: true,
                    unhideWindow: true,
                },
            },
        });
    }
    googletag.pubads().enableSingleRequest();
    googletag.pubads().collapseEmptyDivs();
    googletag.enableServices();
});