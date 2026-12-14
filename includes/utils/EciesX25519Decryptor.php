<?php
namespace XBlog\Utils;

class EciesX25519Decryptor
{
    private const KDF_INFO = '112';

    /**
     * ECIES X25519 解密 (AES-256-GCM)
     *
     * @param string $privateKeyHex 接收方私钥 (Hex, 32字节)
     * @param string $ciphertextBase64 密文载荷 (Base64)
     * @param string $aad 附加认证数据 (可选，需与加密端一致)
     * @return string 解密后的明文
     */
    public static function decrypt(string $privateKeyHex, string $ciphertextBase64, string $aad = ''): string
    {
        $privKey = hex2bin($privateKeyHex);
        if (strlen($privKey) !== 32) {
            throw new \InvalidArgumentException('私钥必须是 32 字节');
        }

        $payload = base64_decode($ciphertextBase64, true);
        // 拆分结构
        $ephPub = substr($payload, 0, 32);   // 临时公钥
        $nonce  = substr($payload, 32, 12);   // IV/Nonce
        $ctTag  = substr($payload, 44);       // 密文+GCM Tag

        // 验证临时公钥长度
        if (strlen($ephPub) !== 32) {
            throw new \InvalidArgumentException(sprintf('临时公钥长度错误，期望32字节，实际%d字节', strlen($ephPub)));
        }

        // 🔑 X25519 ECDH: 与前端 x25519.scalarMult 完全对应
        $shared = sodium_crypto_scalarmult($privKey, $ephPub);

        // HKDF-SHA256 派生 AES 密钥
        $aesKey = hash_hkdf('sha256', $shared, 32, self::KDF_INFO, '');

        if (!sodium_crypto_aead_aes256gcm_is_available()) {
            throw new \RuntimeException('服务器未启用 AES-NI');
        }

        // 解密验证
        $pt = sodium_crypto_aead_aes256gcm_decrypt($ctTag, $aad, $nonce, $aesKey);
        if ($pt === false) {
            throw new \RuntimeException('解密失败：认证标签不匹配');
        }

        return $pt;
    }
}