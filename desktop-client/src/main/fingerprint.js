'use strict';

const os = require('os');
const crypto = require('crypto');
const si = require('systeminformation');

/**
 * Generates a deterministic SHA-256 hardware fingerprint using:
 *  - CPU model
 *  - First non-virtual MAC address
 *  - OS hostname
 *
 * The fingerprint is stable across reboots but unique to the hardware.
 */

async function getMacAddress() {
  try {
    const interfaces = await si.networkInterfaces();
    const candidates = interfaces
      .filter(i => !i.virtual && !i.internal && i.mac && i.mac !== '00:00:00:00:00:00')
      .sort((a, b) => a.iface.localeCompare(b.iface));

    if (candidates.length > 0) {
      return candidates[0].mac.toLowerCase();
    }
  } catch (_) {}

  // Fallback to Node's built-in
  const nets = os.networkInterfaces();
  for (const name of Object.keys(nets).sort()) {
    for (const net of nets[name]) {
      if (!net.internal && net.mac && net.mac !== '00:00:00:00:00:00') {
        return net.mac.toLowerCase();
      }
    }
  }

  return 'unknown-mac';
}

async function getCpuModel() {
  try {
    const cpu = await si.cpu();
    return (cpu.manufacturer + ' ' + cpu.brand).trim().toLowerCase();
  } catch (_) {
    return os.cpus()[0]?.model?.toLowerCase() ?? 'unknown-cpu';
  }
}

/**
 * Returns { fingerprint, hostname, platform, raw }
 */
async function generateFingerprint() {
  const [mac, cpu] = await Promise.all([getMacAddress(), getCpuModel()]);
  const hostname = os.hostname().toLowerCase();
  const platform = os.platform();

  // Normalize and concat
  const raw = `${cpu}|${mac}|${hostname}`;
  const fingerprint = crypto.createHash('sha256').update(raw).digest('hex');

  return { fingerprint, hostname, platform, raw };
}

module.exports = { generateFingerprint };
