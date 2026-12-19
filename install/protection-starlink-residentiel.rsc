# ====================================================================
# Protection Starlink Residentiel - MikroTik RB2011 (Zinbconnect)
# Objectif :
# 1. Proteger le plafond CGNAT Starlink (1200 sessions simultanees)
# 2. Reduire les requetes DNS sortantes via cache local 4 Mo
# 3. Purger rapidement les sessions TCP/UDP fantomes (1h au lieu de 24h)
# 4. Bloquer SMTP port 25 et ports P2P/Torrent classiques (risque DMCA)
# ====================================================================

# 1. Connection tracking : purge rapide des sessions inactives
/ip firewall connection tracking
set tcp-established-timeout=1h tcp-max-retrans-timeout=1m tcp-unacked-timeout=1m udp-stream-timeout=1m generic-timeout=3m

# 2. Cache DNS local etendu a 4 Mo (economise les requetes vers Starlink)
/ip dns
set allow-remote-requests=yes cache-size=4096KiB

# 3. Nettoyage d'eventuelles anciennes regles identiques avant ajout
:do { /ip firewall filter remove [find comment~"Starlink"] } on-error={ }
:do { /ip firewall filter remove [find comment~"Anti-spam SMTP"] } on-error={ }

# 4. Regles de protection sur la chaine forward (nouvelles connexions clients)
/ip firewall filter
add chain=forward action=drop protocol=tcp dst-port=25 in-interface=lan comment="Anti-spam SMTP port 25 (protection Starlink)"
add chain=forward action=drop protocol=tcp dst-port=6881-6889 in-interface=lan comment="Blocage ports P2P/Torrent TCP (protection DMCA Starlink)"
add chain=forward action=drop protocol=udp dst-port=6881-6889 in-interface=lan comment="Blocage ports P2P/Torrent UDP (protection DMCA Starlink)"
add chain=forward action=drop protocol=tcp connection-state=new connection-limit=150,32 in-interface=lan comment="Limite 150 connexions TCP par client (protection CGNAT Starlink 1200)"
