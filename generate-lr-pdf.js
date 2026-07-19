import puppeteer from 'puppeteer';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
(async () => {
    const browser = await puppeteer.launch({ headless: 'new' });
    const page = await browser.newPage();
    
    const filePath = path.resolve(__dirname, 'public', 'lr-blank.html');
    await page.goto('file:///' + filePath.replace(/\\/g, '/'), { waitUntil: 'networkidle0' });

    // Hide the print banner
    await page.addStyleTag({ content: '.no-print { display: none !important; }' });

    const outputPath = path.resolve(__dirname, 'public', 'AGC_Xpress_Blank_LR.pdf');
    await page.pdf({
        path: outputPath,
        format: 'A4',
        printBackground: true,
        margin: { top: '8mm', bottom: '8mm', left: '8mm', right: '8mm' }
    });

    console.log('PDF saved to:', outputPath);
    await browser.close();
})();
