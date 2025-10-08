function createPopupWin(pageURL, pageTitle, popupWinWidth, popupWinHeight) {
    // Calculate center position for the popup
    let left = (screen.width - popupWinWidth) / 2;
    let top = (screen.height - popupWinHeight) / 2;

    // Open the popup window
    let myWindow = window.open(
        pageURL,
        pageTitle,
        'resizable=yes, width=' + popupWinWidth + 
        ', height=' + popupWinHeight + 
        ', top=' + top + 
        ', left=' + left
    );

    // Optional: Remove scrollbars (if content fits)
    myWindow.document.body.style.overflow = 'hidden';
}