FROM debian:bookworm-slim

RUN apt-get update && apt-get install -y --no-install-recommends cron \
    && rm -rf /var/lib/apt/lists/*

COPY transfer_json.sh /usr/local/bin/transfer_json.sh
COPY crontab /etc/cron.d/json-transfer

RUN chmod +x /usr/local/bin/transfer_json.sh \
    && chmod 0644 /etc/cron.d/json-transfer \
    && crontab /etc/cron.d/json-transfer

CMD ["sh", "-c", "cron && tail -f /dev/null"]