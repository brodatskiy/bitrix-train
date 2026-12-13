(function () {
    window.MyContent = window.MyContent || {};
    window.MyContent.Iblock = window.MyContent.Iblock || {};
    window.MyContent.Iblock.Editor = window.MyContent.Iblock.Editor || {};

    window.MyContent.Iblock.Editor.render = function (selector, params) {
        const container = document.querySelector(selector);
        if (!container)
        {
            return;
        }

        const iblockId = params && params.iblockId ? params.iblockId : '';
        container.textContent = 'Iblock editor: ' + String(iblockId);
    };
})();
