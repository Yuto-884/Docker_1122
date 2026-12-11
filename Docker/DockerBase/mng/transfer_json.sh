
#!/bin/sh

mkdir -p /storage

for file in /source_json/*.json
do
    if [ -f "$file" ]; then
        cp -n "$file" /storage/
    fi
done
