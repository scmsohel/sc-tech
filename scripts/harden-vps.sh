#!/usr/bin/env bash
# Basic server hardening for a NEW VPS: firewall, brute-force blocker, automatic security updates.
# Opt-in, never run by install.sh. Do NOT run inside a Proxmox LXC (the host handles the firewall there).
#
#   CONFIRM=yes SSH_PORT=22 sudo -E ./scripts/harden-vps.sh
#
# Make sure you can log in with an SSH key first; this script does not change SSH login settings.
set -euo pipefail
[ "${CONFIRM:-}" = "yes" ] || { echo "Read the header of this file, then run with CONFIRM=yes"; exit 1; }
SSH_PORT="${SSH_PORT:-22}"

apt-get install -y --no-install-recommends ufw fail2ban unattended-upgrades

ufw default deny incoming
ufw default allow outgoing
ufw allow "$SSH_PORT"/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw --force enable

systemctl enable --now fail2ban
dpkg-reconfigure -f noninteractive unattended-upgrades || true

echo "Done. Firewall: SSH ($SSH_PORT), 80, 443 only. Test a NEW ssh login before closing this one."
