'use strict';

function init() {
    const cogButton = document.getElementById('cog');
    var image = document.getElementById('change')
    if (cogButton) {
        cogButton.addEventListener('click', function () {
            console.log('buttontrue');
            document.getElementById('change')
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}