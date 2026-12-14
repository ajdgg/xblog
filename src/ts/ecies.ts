import { x25519 } from '@noble/curves/ed25519.js';
import { sha256 } from '@noble/hashes/sha2.js';
import { hkdf } from '@noble/hashes/hkdf.js';

export class ecies {
    async ecies(msg: string, pubKey: string | Uint8Array) {
        if (!pubKey) return;

        if (typeof pubKey === 'string') {
            pubKey = new Uint8Array(pubKey.match(/[\da-f]{2}/gi)!.map(h => parseInt(h, 16)));
        }

        if (!(pubKey instanceof Uint8Array) || pubKey.length !== 32) {
            throw new Error('公钥必须是32字节的Uint8Array');
        }

        // 临时密钥 + X25519 ECDH
        const ephPriv = x25519.utils.randomSecretKey();
        const ephPub = x25519.getPublicKey(ephPriv);
        const shared = x25519.scalarMult(ephPriv, pubKey);

        // HKDF-SHA256 派生 AES 密钥 (对齐 PHP)
        const info = new TextEncoder().encode('112');
        const aesKey = hkdf(sha256, shared, new Uint8Array(0), info, 32);

        // AES-256-GCM 加密
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const cryptoKey = await crypto.subtle.importKey(
            'raw', aesKey, { name: 'AES-GCM' }, false, ['encrypt']
        );
        const ctWithTag = await crypto.subtle.encrypt(
            { name: 'AES-GCM', iv }, cryptoKey, new TextEncoder().encode(msg)
        );

        // 组装载荷: [32B ephPub][12B IV][ct+16B Tag]
        const payload = new Uint8Array(32 + 12 + ctWithTag.byteLength);
        payload.set(ephPub, 0);
        payload.set(iv, 32);
        payload.set(new Uint8Array(ctWithTag), 44);
        return this.uint8ToBase64(payload);
    }

    uint8ToBase64(bytes: Uint8Array) {
        let binary = '';
        const chunkSize = 8192;
        for (let i = 0; i < bytes.length; i += chunkSize) {
            const chunk = bytes.subarray(i, i + chunkSize);
            binary += String.fromCharCode(...chunk);
        }
        return btoa(binary);
    }
}