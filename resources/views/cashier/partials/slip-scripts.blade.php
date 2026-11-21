{{-- Shared printing for the slips (receipt and bill): 58mm page size for the print dialog, and the picture the USB thermal printer prints --}}
    <script>
        /* Prints on the 58mm thermal roll: right before the print dialog opens, switch to the thermal
           layout, measure how long the receipt is, and set the page to exactly 58mm × that length —
           so the printer feeds only as much paper as the receipt needs (and "Save as PDF" gives a
           receipt-sized PDF). Everything goes back to the normal look once the dialog closes. */
        (function () {
            const PAPER_WIDTH_MM = 58;
            const PX_TO_MM = 25.4 / 96;

            window.addEventListener('beforeprint', () => {
                document.documentElement.classList.add('thermal-print');
                const paper = document.querySelector('.receipt-paper');
                const lengthMm = Math.ceil(paper.getBoundingClientRect().height * PX_TO_MM) + 2;

                let style = document.getElementById('thermalPage');
                if (!style) {
                    style = document.createElement('style');
                    style.id = 'thermalPage';
                    document.head.appendChild(style);
                }
                style.textContent = `@page { size: ${PAPER_WIDTH_MM}mm ${lengthMm}mm; margin: 0; }`;
            });

            window.addEventListener('afterprint', () => {
                document.documentElement.classList.remove('thermal-print');
            });
        })();

        /* For printing straight to the thermal printer over USB (public/js/thermal-printer.js):
           draws the receipt, in the thermal layout, as a picture exactly as wide as the printer's
           print head (384 dots), then puts the page back to its normal look. */
        window.renderThermalReceipt = async function (dotsWide) {
            const root = document.documentElement;
            root.classList.add('thermal-print');
            try {
                await document.fonts.ready;
                const paper = document.querySelector('.receipt-paper');
                return await html2canvas(paper, {
                    scale: dotsWide / paper.getBoundingClientRect().width,   // 48mm of receipt → 384 dots
                    backgroundColor: '#ffffff',
                    logging: false,
                    windowWidth: root.scrollWidth,
                    windowHeight: root.scrollHeight,
                });
            } finally {
                root.classList.remove('thermal-print');
            }
        };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" crossorigin="anonymous"></script>
