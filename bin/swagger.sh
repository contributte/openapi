#!/usr/bin/env bash
# Manages Swagger UI assets of the Tracy panel, which come from the swagger-ui-dist package
set -euo pipefail

TARGET="$(cd "$(dirname "$0")/.." && pwd)/src/Tracy/templates/assets"
FILES=(swagger-ui-bundle.js swagger-ui-standalone-preset.js swagger-ui.css LICENSE NOTICE)
REGISTRY="https://registry.npmjs.org/swagger-ui-dist"

usage() {
	cat <<USAGE
Usage: $0 <command>

Commands:
  update [version]  Update Swagger UI to the given version (default: latest release)
  version           Print the bundled Swagger UI version
USAGE
}

# Reads a value from the JSON file by the given keys
json() {
	php -r '$v = json_decode(file_get_contents($argv[1]), true, flags: JSON_THROW_ON_ERROR); foreach (array_slice($argv, 2) as $k) { $v = $v[$k]; } echo $v;' "$@"
}

update() {
	local version="${1:-latest}"
	TMP="$(mktemp -d)"
	trap 'rm -rf "${TMP}"' EXIT

	# Package metadata provides the version, the tarball URL and its Subresource Integrity hash
	curl -fsSL "${REGISTRY}/${version}" -o "${TMP}/package.json"
	version="$(json "${TMP}/package.json" version)"
	local tarball integrity actual
	tarball="$(json "${TMP}/package.json" dist tarball)"
	integrity="$(json "${TMP}/package.json" dist integrity)"

	curl -fsSL "${tarball}" -o "${TMP}/package.tgz"
	actual="sha512-$(openssl dgst -sha512 -binary "${TMP}/package.tgz" | openssl base64 -A)"
	if [ "${actual}" != "${integrity}" ]; then
		echo "Integrity check of swagger-ui-dist ${version} failed: expected ${integrity}, got ${actual}" >&2
		exit 1
	fi

	tar -xzf "${TMP}/package.tgz" -C "${TMP}" "${FILES[@]/#/package/}"
	for file in "${FILES[@]}"; do
		cp "${TMP}/package/${file}" "${TARGET}/${file}"
	done

	# Assets are inlined into the Tracy panel, so the source maps cannot be resolved
	sed -i.bak '/^\/[\/*]# sourceMappingURL=/d' "${TARGET}"/*.js "${TARGET}"/*.css
	rm -f "${TARGET}"/*.bak

	echo "${version}" > "${TARGET}/VERSION"
	echo "Swagger UI updated to ${version}"
}

case "${1:-}" in
	update)
		update "${2:-}"
		;;
	version)
		cat "${TARGET}/VERSION"
		;;
	*)
		usage
		[ "${1:-}" = "help" ] || [ "${1:-}" = "--help" ] || exit 1
		;;
esac
