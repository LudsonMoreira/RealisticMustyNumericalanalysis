#!/bin/bash
set -e

mkdir -p tmp

# Create minimal mime.types
cat > tmp/mime.types << 'EOF'
text/html html htm
text/css css
text/javascript js
application/json json
image/png png
image/jpeg jpg jpeg
image/gif gif
image/svg+xml svg
application/pdf pdf
EOF

# Start PHP-FPM in background
php-fpm -y php-fpm.conf &
FPM_PID=$!

echo "PHP-FPM started (PID: $FPM_PID)"
echo "Starting Apache on port 5000..."

# Start Apache in foreground
httpd -f /home/runner/workspace/apache.conf -DFOREGROUND

# If Apache exits, kill FPM too
kill $FPM_PID 2>/dev/null
