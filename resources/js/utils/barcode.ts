const EXP = new Uint8Array(512);
const LOG = new Uint8Array(256);

(() => {
    let x = 1;
    for (let i = 0; i < 255; i++) {
        EXP[i] = x;
        LOG[x] = i;
        x <<= 1;
        if (x & 0x100) x ^= 0x11d;
    }
    for (let i = 255; i < 512; i++) {
        EXP[i] = EXP[i - 255];
    }
})();

function gfMultiply(a: number, b: number): number {
    return a === 0 || b === 0 ? 0 : EXP[LOG[a] + LOG[b]];
}

const RS_BLOCKS: Record<number, { data: number; ecc: number; blocks: number }> = {
    1: { data: 19, ecc: 7, blocks: 1 },
    2: { data: 34, ecc: 10, blocks: 1 },
    3: { data: 55, ecc: 15, blocks: 1 },
    4: { data: 80, ecc: 20, blocks: 1 },
    5: { data: 108, ecc: 26, blocks: 1 },
    6: { data: 136, ecc: 18, blocks: 2 },
};

function rsGenerator(degree: number): number[] {
    let result = [1];
    for (let i = 0; i < degree; i++) {
        const next = new Array(result.length + 1).fill(0);
        result.forEach((coefficient, index) => {
            next[index] ^= coefficient;
            next[index + 1] ^= gfMultiply(coefficient, EXP[i]);
        });
        result = next;
    }
    return result;
}

function rsEncode(data: number[], degree: number): number[] {
    const generator = rsGenerator(degree);
    const remainder = [...data, ...new Array(degree).fill(0)];

    data.forEach((_, index) => {
        const coefficient = remainder[index];
        if (coefficient === 0) return;
        generator.forEach((value, position) => {
            remainder[index + position] ^= gfMultiply(value, coefficient);
        });
    });

    return remainder.slice(data.length);
}

function utf8Bytes(value: string): number[] {
    return Array.from(new TextEncoder().encode(value));
}

function dataCodewords(bytes: number[], version: number): number[] {
    const bits: number[] = [];
    const pushBits = (value: number, length: number) => {
        for (let i = length - 1; i >= 0; i--) {
            bits.push((value >>> i) & 1);
        }
    };

    pushBits(0b0100, 4);
    pushBits(bytes.length, 8);
    bytes.forEach((byte) => pushBits(byte, 8));

    const capacity = RS_BLOCKS[version].data * 8;
    for (let i = 0; i < 4 && bits.length < capacity; i++) {
        bits.push(0);
    }
    while (bits.length % 8 !== 0) {
        bits.push(0);
    }

    const result: number[] = [];
    for (let i = 0; i < bits.length; i += 8) {
        let byte = 0;
        for (let j = 0; j < 8; j++) {
            byte = (byte << 1) | bits[i + j];
        }
        result.push(byte);
    }

    let pad = 0xec;
    while (result.length < RS_BLOCKS[version].data) {
        result.push(pad);
        pad = pad === 0xec ? 0x11 : 0xec;
    }

    return result;
}

export function generateQr(value: string): boolean[][] {
    const bytes = utf8Bytes(value);
    let version = 0;
    for (let candidate = 1; candidate <= 6; candidate++) {
        if (12 + bytes.length * 8 <= RS_BLOCKS[candidate].data * 8) {
            version = candidate;
            break;
        }
    }
    if (!version) {
        throw new Error('QR payload terlalu panjang');
    }

    const block = RS_BLOCKS[version];
    const data = dataCodewords(bytes, version);
    const ecc = rsEncode(data, block.ecc);
    const size = 17 + 4 * version;
    const modules: boolean[][] = Array.from({ length: size }, () => new Array(size).fill(false));
    const isFunction: boolean[][] = Array.from({ length: size }, () => new Array(size).fill(false));

    const setFunction = (x: number, y: number, dark: boolean) => {
        if (x < 0 || y < 0 || x >= size || y >= size) return;
        modules[y][x] = dark;
        isFunction[y][x] = true;
    };

    [[3, 3], [size - 4, 3], [3, size - 4]].forEach(([cx, cy]) => {
        for (let dy = -4; dy <= 4; dy++) {
            for (let dx = -4; dx <= 4; dx++) {
                const distance = Math.max(Math.abs(dx), Math.abs(dy));
                setFunction(cx + dx, cy + dy, distance <= 1 || distance === 3);
            }
        }
    });

    for (let i = 8; i < size - 8; i++) {
        setFunction(i, 6, i % 2 === 0);
        setFunction(6, i, i % 2 === 0);
    }

    if (version >= 2) {
        const center = size - 7;
        for (let dy = -2; dy <= 2; dy++) {
            for (let dx = -2; dx <= 2; dx++) {
                setFunction(center + dx, center + dy, Math.max(Math.abs(dx), Math.abs(dy)) !== 1);
            }
        }
    }

    for (let i = 0; i < 9; i++) {
        if (i !== 6) {
            setFunction(8, i, false);
            setFunction(i, 8, false);
        }
    }
    for (let i = 0; i < 8; i++) {
        setFunction(size - 1 - i, 8, false);
        setFunction(8, size - 1 - i, false);
    }
    setFunction(8, size - 8, true);

    const codewords = [...data, ...ecc];
    const bits: boolean[] = [];
    codewords.forEach((byte) => {
        for (let i = 7; i >= 0; i--) {
            bits.push(((byte >>> i) & 1) === 1);
        }
    });

    let bitIndex = 0;
    for (let right = size - 1; right >= 1; right -= 2) {
        if (right === 6) right = 5;
        for (let vertical = 0; vertical < size; vertical++) {
            for (let offset = 0; offset < 2; offset++) {
                const x = right - offset;
                const upward = ((right + 1) & 2) === 0;
                const y = upward ? size - 1 - vertical : vertical;
                if (isFunction[y][x]) continue;
                let dark = bits[bitIndex++] ?? false;
                if ((x + y) % 2 === 0) dark = !dark;
                modules[y][x] = dark;
            }
        }
    }

    let remainder = 0b01000;
    for (let i = 0; i < 10; i++) {
        remainder = (remainder << 1) ^ ((remainder >>> 9) * 0x537);
    }
    const formatBits = ((0b01000 << 10) | remainder) ^ 0x5412;
    const bitAt = (index: number) => ((formatBits >>> index) & 1) === 1;

    for (let i = 0; i <= 5; i++) setFunction(8, i, bitAt(i));
    setFunction(8, 7, bitAt(6));
    setFunction(8, 8, bitAt(7));
    setFunction(7, 8, bitAt(8));
    for (let i = 9; i < 15; i++) setFunction(14 - i, 8, bitAt(i));
    for (let i = 0; i < 8; i++) setFunction(size - 1 - i, 8, bitAt(i));
    for (let i = 8; i < 15; i++) setFunction(8, size - 15 + i, bitAt(i));
    setFunction(8, size - 8, true);

    return modules;
}

function escapeXml(value: string): string {
    return value
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&apos;');
}

export interface StickerData {
    code: string;
    year: number | string;
    name: string;
    category: string;
    location: string;
    url: string;
}

export function qrRects(value: string, x: number, y: number, moduleSize: number): string {
    const matrix = generateQr(value);
    const scale = moduleSize;
    return matrix
        .map((row, rowIndex) =>
            row
                .map((dark, columnIndex) =>
                    dark ? `<rect x="${x + columnIndex * scale}" y="${y + rowIndex * scale}" width="${scale}" height="${scale}" fill="#0F172A"/>` : '',
                )
                .join(''),
        )
        .join('');
}

export function buildStickerSvg(data: StickerData, showUrl: boolean = true): string {
    const code = escapeXml((data.code || 'INV-000').toUpperCase());
    const year = escapeXml(String(data.year || '2026'));
    const name = escapeXml(data.name || 'Nama Barang');
    const meta = escapeXml(`${data.category || 'Kategori'} · ${data.location || 'Lokasi'}`);
    const url = escapeXml(data.url);
    const moduleSize = 3;
    const qr = generateQr(data.url);
    const qrSize = (qr.length + 8) * moduleSize;
    const svgWidth = Math.max(320, qrSize + 40);
    const svgHeight = showUrl ? 120 + qrSize + 44 : 120 + qrSize + 28;

    return `<svg xmlns="http://www.w3.org/2000/svg" width="${svgWidth}" height="${svgHeight}" viewBox="0 0 ${svgWidth} ${svgHeight}">
  <rect width="100%" height="100%" fill="#FFFFFF"/>
  <rect x="8" y="8" width="${svgWidth - 16}" height="${svgHeight - 16}" rx="8" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="2"/>
  <rect x="20" y="20" width="20" height="20" rx="3" fill="#0369A1"/>
  <text x="25" y="34" font-family="Arial,sans-serif" font-size="11" fill="#FFFFFF">RT</text>
  <text x="48" y="35" font-family="Arial,sans-serif" font-size="12" font-weight="bold" fill="#0F172A">INVENTARIS RT 05</text>
  <rect x="${svgWidth - 92}" y="20" width="72" height="20" rx="10" fill="#E0F2FE"/>
  <text x="${svgWidth - 82}" y="34" font-family="Arial,sans-serif" font-size="10" fill="#075985">Tahun ${year}</text>
  <line x1="20" y1="50" x2="${svgWidth - 20}" y2="50" stroke="#E0F2FE" stroke-width="1"/>
  <text x="20" y="72" font-family="Arial,sans-serif" font-size="16" font-weight="bold" fill="#0F172A">${name}</text>
  <text x="20" y="88" font-family="Arial,sans-serif" font-size="11" fill="#475569">${meta}</text>
  <rect x="${(svgWidth - qrSize) / 2}" y="100" width="${qrSize}" height="${qrSize}" fill="#FFFFFF"/>
  ${qrRects(data.url, (svgWidth - qrSize) / 2 + 4 * moduleSize, 100 + 4 * moduleSize, moduleSize)}
  <text x="${svgWidth / 2}" y="${110 + qrSize}" text-anchor="middle" font-family="Arial,sans-serif" font-size="11" letter-spacing="1" fill="#0F172A">${code} · THN ${year}</text>
  ${showUrl ? `<text x="${svgWidth / 2}" y="${128 + qrSize}" text-anchor="middle" font-family="Arial,sans-serif" font-size="9" fill="#475569">${url}</text>` : ''}
  <text x="${svgWidth / 2}" y="${svgHeight - 12}" text-anchor="middle" font-family="Arial,sans-serif" font-size="10" fill="#475569">Milik Warga RT 05 · Storefy</text>
</svg>`;
}
