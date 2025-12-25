/**
 * Contrast Testing Utilities
 * Tools for testing and validating color contrast ratios
 */

class ContrastTester {
    constructor() {
        this.WCAG_AA_NORMAL = 4.5;
        this.WCAG_AA_LARGE = 3.0;
        this.WCAG_AAA_NORMAL = 7.0;
        this.WCAG_AAA_LARGE = 4.5;
    }

    /**
     * Calculate relative luminance of a color
     * @param {string} color - Hex color string (e.g., '#ffffff')
     * @returns {number} Relative luminance value
     */
    getLuminance(color) {
        // Remove # if present
        color = color.replace('#', '');
        
        // Convert to RGB
        const r = parseInt(color.substr(0, 2), 16) / 255;
        const g = parseInt(color.substr(2, 2), 16) / 255;
        const b = parseInt(color.substr(4, 2), 16) / 255;

        // Apply gamma correction
        const sR = r <= 0.03928 ? r / 12.92 : Math.pow((r + 0.055) / 1.055, 2.4);
        const sG = g <= 0.03928 ? g / 12.92 : Math.pow((g + 0.055) / 1.055, 2.4);
        const sB = b <= 0.03928 ? b / 12.92 : Math.pow((b + 0.055) / 1.055, 2.4);

        return 0.2126 * sR + 0.7152 * sG + 0.0722 * sB;
    }

    /**
     * Calculate contrast ratio between two colors
     * @param {string} color1 - First color (hex)
     * @param {string} color2 - Second color (hex)
     * @returns {number} Contrast ratio
     */
    getContrastRatio(color1, color2) {
        const lum1 = this.getLuminance(color1);
        const lum2 = this.getLuminance(color2);
        
        const brightest = Math.max(lum1, lum2);
        const darkest = Math.min(lum1, lum2);
        
        return (brightest + 0.05) / (darkest + 0.05);
    }

    /**
     * Check if contrast ratio meets WCAG standards
     * @param {number} ratio - Contrast ratio
     * @param {string} level - 'AA' or 'AAA'
     * @param {boolean} isLarge - Is the text large (18pt+ or 14pt+ bold)
     * @returns {boolean} Whether the ratio meets the standard
     */
    meetsWCAG(ratio, level = 'AA', isLarge = false) {
        if (level === 'AAA') {
            return ratio >= (isLarge ? this.WCAG_AAA_LARGE : this.WCAG_AAA_NORMAL);
        }
        return ratio >= (isLarge ? this.WCAG_AA_LARGE : this.WCAG_AA_NORMAL);
    }

    /**
     * Test all text elements on the page for contrast
     * @returns {Array} Array of test results
     */
    testPageContrast() {
        const results = [];
        const textElements = document.querySelectorAll('h1, h2, h3, h4, h5, h6, p, a, span, div, button, input, label');

        textElements.forEach((element, index) => {
            const styles = window.getComputedStyle(element);
            const textColor = this.rgbToHex(styles.color);
            const bgColor = this.getBackgroundColor(element);
            
            if (textColor && bgColor) {
                const ratio = this.getContrastRatio(textColor, bgColor);
                const fontSize = parseFloat(styles.fontSize);
                const fontWeight = styles.fontWeight;
                const isLarge = fontSize >= 18 || (fontSize >= 14 && (fontWeight === 'bold' || parseInt(fontWeight) >= 700));

                results.push({
                    element: element,
                    elementIndex: index,
                    textColor: textColor,
                    backgroundColor: bgColor,
                    contrastRatio: ratio,
                    isLarge: isLarge,
                    meetsAA: this.meetsWCAG(ratio, 'AA', isLarge),
                    meetsAAA: this.meetsWCAG(ratio, 'AAA', isLarge),
                    tagName: element.tagName.toLowerCase(),
                    className: element.className,
                    text: element.textContent.trim().substring(0, 50)
                });
            }
        });

        return results;
    }

    /**
     * Get the effective background color of an element
     * @param {Element} element - DOM element
     * @returns {string} Hex color string
     */
    getBackgroundColor(element) {
        let current = element;
        
        while (current && current !== document.body) {
            const styles = window.getComputedStyle(current);
            const bgColor = styles.backgroundColor;
            
            if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                return this.rgbToHex(bgColor);
            }
            
            current = current.parentElement;
        }
        
        // Default to white if no background found
        return '#ffffff';
    }

    /**
     * Convert RGB color to hex
     * @param {string} rgb - RGB color string
     * @returns {string} Hex color string
     */
    rgbToHex(rgb) {
        if (rgb.startsWith('#')) return rgb;
        
        const match = rgb.match(/\d+/g);
        if (!match || match.length < 3) return '#000000';
        
        const r = parseInt(match[0]);
        const g = parseInt(match[1]);
        const b = parseInt(match[2]);
        
        return '#' + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
    }

    /**
     * Generate a contrast report
     * @returns {Object} Detailed contrast report
     */
    generateReport() {
        const results = this.testPageContrast();
        const failing = results.filter(r => !r.meetsAA);
        const warnings = results.filter(r => r.meetsAA && !r.meetsAAA);
        
        return {
            totalElements: results.length,
            passing: results.filter(r => r.meetsAA).length,
            failing: failing.length,
            warnings: warnings.length,
            passRate: ((results.length - failing.length) / results.length * 100).toFixed(1),
            results: results,
            failingElements: failing,
            warningElements: warnings
        };
    }

    /**
     * Log contrast report to console
     */
    logReport() {
        const report = this.generateReport();
        
        console.group('🎨 Contrast Testing Report');
        console.log(`📊 Total Elements: ${report.totalElements}`);
        console.log(`✅ Passing (WCAG AA): ${report.passing}`);
        console.log(`❌ Failing (WCAG AA): ${report.failing}`);
        console.log(`⚠️ Warnings (AA but not AAA): ${report.warnings}`);
        console.log(`📈 Pass Rate: ${report.passRate}%`);
        
        if (report.failingElements.length > 0) {
            console.group('❌ Failing Elements');
            report.failingElements.forEach(item => {
                console.log(`${item.tagName}.${item.className}: ${item.contrastRatio.toFixed(2)}:1 (${item.textColor} on ${item.backgroundColor})`);
            });
            console.groupEnd();
        }
        
        console.groupEnd();
        
        return report;
    }

    /**
     * Highlight failing elements on the page
     */
    highlightFailingElements() {
        const report = this.generateReport();
        
        // Remove existing highlights
        document.querySelectorAll('.contrast-fail-highlight').forEach(el => {
            el.classList.remove('contrast-fail-highlight');
        });
        
        // Add CSS for highlighting if not exists
        if (!document.getElementById('contrast-highlight-styles')) {
            const style = document.createElement('style');
            style.id = 'contrast-highlight-styles';
            style.textContent = `
                .contrast-fail-highlight {
                    outline: 3px solid red !important;
                    outline-offset: 2px !important;
                    position: relative !important;
                }
                .contrast-fail-highlight::after {
                    content: "❌ Low Contrast";
                    position: absolute;
                    top: -25px;
                    left: 0;
                    background: red;
                    color: white;
                    padding: 2px 6px;
                    font-size: 10px;
                    border-radius: 3px;
                    z-index: 9999;
                }
            `;
            document.head.appendChild(style);
        }
        
        // Highlight failing elements
        report.failingElements.forEach(item => {
            item.element.classList.add('contrast-fail-highlight');
        });
        
        console.log(`Highlighted ${report.failingElements.length} failing elements`);
    }
}

// Initialize contrast tester
window.contrastTester = new ContrastTester();

// Add console commands for easy testing
window.testContrast = () => window.contrastTester.logReport();
window.highlightContrast = () => window.contrastTester.highlightFailingElements();

// Auto-test in development mode
if (process.env.NODE_ENV === 'development') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            console.log('🎨 Contrast testing available. Use testContrast() or highlightContrast() in console.');
        }, 1000);
    });
}

export default ContrastTester;