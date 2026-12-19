#!/usr/bin/env bash
# Updates Swagger UI assets of the Tracy panel from the swagger-ui-dist package
# Usage: bin/update-swagger-ui.sh [version]
set -euo pipefail

VERSION="${1:-$(cat "$(dirname "$0")/../src/Tracy/templates/assets/VERSION")}"
TARGET="$(cd "$(dirname "$0")/.." && pwd)/src/Tracy/templates/assets"
FILES=(swagger-ui-bundle.js swagger-ui-standalone-preset.js swagger-ui.css LICENSE NOTICE)

TMP="$(mktemp -d)"
trap 'rm -rf "${TMP}"' EXIT

# Package metadata provides the tarball URL and its Subresource Integrity hash
curl -fsSL "https://registry.npmjs.org/swagger-ui-dist/${VERSION}" -o "${TMP}/package.json"
TARBALL="$(php -r 'echo json_decode(file_get_contents($argv[1]), true, flags: JSON_THROW_ON_ERROR)["dist"]["tarball"];' "${TMP}/package.json")"
INTEGRITY="$(php -r 'echo json_decode(file_get_contents($argv[1]), true, flags: JSON_THROW_ON_ERROR)["dist"]["integrity"];' "${TMP}/package.json")"

curl -fsSL "${TARBALL}" -o "${TMP}/package.tgz"
ACTUAL="sha512-$(openssl dgst -sha512 -binary "${TMP}/package.tgz" | openssl base64 -A)"
if [ "${ACTUAL}" != "${INTEGRITY}" ]; then
	echo "Integrity check of swagger-ui-dist ${VERSION} failed: expected ${INTEGRITY}, got ${ACTUAL}" >&2
	exit 1
fi

tar -xzf "${TMP}/package.tgz" -C "${TMP}" "${FILES[@]/#/package/}"
for FILE in "${FILES[@]}"; do
	cp "${TMP}/package/${FILE}" "${TARGET}/${FILE}"
done

# Assets are inlined into the Tracy panel, so the source maps cannot be resolved
sed -i.bak '/^\/[\/*]# sourceMappingURL=/d' "${TARGET}"/*.js "${TARGET}"/*.css
rm -f "${TARGET}"/*.bak

echo "${VERSION}" > "${TARGET}/VERSION"
echo "Swagger UI updated to ${VERSION}"
